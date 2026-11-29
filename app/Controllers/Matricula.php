<?php

namespace App\Controllers;

use App\Models\CursoModel;
use App\Models\EstudianteModel;
use App\Models\MatriculaModel;
use RuntimeException;
use Throwable;

/**
 * Controlador del formulario de matrícula.
 *
 * Flujo:
 *   GET  /matricula                   -> formulario (código de matrícula)
 *   POST /matricula/buscar            -> valida el código y redirige
 *   GET  /matricula/estado/{codigo}   -> decide los 3 estados posibles
 *   GET  /matricula/cursos/{codigo}   -> registrado NO matriculado
 *   POST /matricula/registrar         -> guarda la matrícula de cursos
 *   GET  /matricula/mis-cursos/{codigo} -> registrado y matriculado
 */
class Matricula extends BaseController
{
    private EstudianteModel $estudianteModel;
    private CursoModel $cursoModel;
    private MatriculaModel $matriculaModel;
    private string $periodo;
    private int $maxCursos;

    public function __construct()
    {
        $this->estudianteModel = new EstudianteModel();
        $this->cursoModel      = new CursoModel();
        $this->matriculaModel  = new MatriculaModel();

        $config          = config('Matricula');
        $this->periodo   = $config->periodo;
        $this->maxCursos = $config->maxCursos;
    }

    /**
     * 1) Formulario que recibe el código de matrícula.
     */
    public function index(): string
    {
        return view('matricula/form', [
            'periodo' => $this->periodo,
        ]);
    }

    /**
     * 2) Valida el código enviado y redirige al estado correspondiente.
     */
    public function buscar()
    {
        $codigo = $this->normalizarCodigo((string) $this->request->getPost('codigo'));

        if ($codigo === '') {
            return redirect()->route('matricula.index')
                ->with('error', 'Debes ingresar un código de matrícula.');
        }

        if (! preg_match('/^[A-Z0-9]{6,12}$/', $codigo)) {
            return redirect()->route('matricula.index')
                ->with('error', 'El código debe tener entre 6 y 12 caracteres alfanuméricos (sin espacios ni guiones).');
        }

        return redirect()->route('matricula.estado', [$codigo]);
    }

    /**
     * 3) Decide entre "NO EXISTE", "registrado no matriculado" y "matriculado".
     */
    public function estado(string $codigo)
    {
        $codigo     = $this->normalizarCodigo($codigo);
        $estudiante = $this->estudianteModel->buscarPorCodigo($codigo);

        // Caso 1: el código no pertenece a ningún estudiante activo
        if ($estudiante === null) {
            return view('matricula/no_existe', [
                'codigo'  => $codigo,
                'periodo' => $this->periodo,
            ]);
        }

        // Caso 2: registrado, pero sin cursos en el periodo
        if (! $this->matriculaModel->estaMatriculado((int) $estudiante['id'], $this->periodo)) {
            return redirect()->route('matricula.cursos', [$estudiante['codigo']]);
        }

        // Caso 3: registrado y matriculado
        return redirect()->route('matricula.misCursos', [$estudiante['codigo']]);
    }

    /**
     * Registrado NO matriculado: muestra los cursos disponibles.
     */
    public function cursos(string $codigo)
    {
        $estudiante = $this->estudianteModel->buscarPorCodigo($this->normalizarCodigo($codigo));

        if ($estudiante === null) {
            return view('matricula/no_existe', [
                'codigo'  => $codigo,
                'periodo' => $this->periodo,
            ]);
        }

        if ($this->matriculaModel->estaMatriculado((int) $estudiante['id'], $this->periodo)) {
            return redirect()->route('matricula.misCursos', [$estudiante['codigo']])
                ->with('info', 'Ya tienes una matrícula registrada en el periodo ' . $this->periodo . '.');
        }

        return view('matricula/cursos', [
            'estudiante' => $estudiante,
            'cursos'     => $this->cursoModel->conInscritos($this->periodo),
            'periodo'    => $this->periodo,
            'maxCursos'  => $this->maxCursos,
        ]);
    }

    /**
     * Guarda la matrícula de cursos (todo o nada, en una transacción).
     */
    public function registrar()
    {
        $codigo     = $this->normalizarCodigo((string) $this->request->getPost('codigo'));
        $estudiante = $this->estudianteModel->buscarPorCodigo($codigo);

        if ($estudiante === null) {
            return redirect()->route('matricula.index')
                ->with('error', 'NO EXISTE: el código ' . esc($codigo) . ' no está registrado.');
        }

        if ($this->matriculaModel->estaMatriculado((int) $estudiante['id'], $this->periodo)) {
            return redirect()->route('matricula.misCursos', [$estudiante['codigo']])
                ->with('info', 'Ya tienes una matrícula registrada en el periodo ' . $this->periodo . '.');
        }

        $seleccion = $this->request->getPost('cursos');

        if (! is_array($seleccion) || $seleccion === []) {
            return redirect()->route('matricula.cursos', [$estudiante['codigo']])
                ->with('error', 'Debes seleccionar al menos un curso.');
        }

        $ids = array_values(array_unique(array_map('intval', $seleccion)));

        if (count($ids) > $this->maxCursos) {
            return redirect()->route('matricula.cursos', [$estudiante['codigo']])
                ->with('error', 'Solo puedes matricularte en ' . $this->maxCursos . ' cursos como máximo.');
        }

        $cursos = $this->cursoModel->whereIn('id', $ids)->findAll();

        if (count($cursos) !== count($ids)) {
            return redirect()->route('matricula.cursos', [$estudiante['codigo']])
                ->with('error', 'Uno de los cursos seleccionados no es válido.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            foreach ($cursos as $curso) {
                if ($this->matriculaModel->contarInscritos((int) $curso['id'], $this->periodo) >= (int) $curso['vacantes']) {
                    throw new RuntimeException('El curso "' . $curso['nombre'] . '" ya no tiene vacantes disponibles.');
                }

                $this->matriculaModel->insert([
                    'estudiante_id' => (int) $estudiante['id'],
                    'curso_id'      => (int) $curso['id'],
                    'periodo'       => $this->periodo,
                    'fecha'         => date('Y-m-d H:i:s'),
                ]);
            }

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();

            return redirect()->route('matricula.cursos', [$estudiante['codigo']])
                ->with('error', $e->getMessage());
        }

        return redirect()->route('matricula.misCursos', [$estudiante['codigo']])
            ->with('success', 'Matrícula registrada correctamente para el periodo ' . $this->periodo . '.');
    }

    /**
     * Registrado y matriculado: lista de cursos en los que está matriculado.
     */
    public function misCursos(string $codigo)
    {
        $estudiante = $this->estudianteModel->buscarPorCodigo($this->normalizarCodigo($codigo));

        if ($estudiante === null) {
            return view('matricula/no_existe', [
                'codigo'  => $codigo,
                'periodo' => $this->periodo,
            ]);
        }

        $cursos = $this->matriculaModel->cursosDeEstudiante((int) $estudiante['id'], $this->periodo);

        // Si por algún motivo no tiene cursos, lo mandamos al apartado de matrícula
        if ($cursos === []) {
            return redirect()->route('matricula.cursos', [$estudiante['codigo']]);
        }

        return view('matricula/mis_cursos', [
            'estudiante'    => $estudiante,
            'cursos'        => $cursos,
            'periodo'       => $this->periodo,
            'totalCreditos' => array_sum(array_column($cursos, 'creditos')),
        ]);
    }

    /**
     * Anula la matrícula del estudiante en el periodo vigente.
     */
    public function anular(string $codigo)
    {
        $estudiante = $this->estudianteModel->buscarPorCodigo($this->normalizarCodigo($codigo));

        if ($estudiante === null) {
            return redirect()->route('matricula.index')
                ->with('error', 'NO EXISTE: el código no está registrado.');
        }

        $this->matriculaModel
            ->where('estudiante_id', (int) $estudiante['id'])
            ->where('periodo', $this->periodo)
            ->delete();

        return redirect()->route('matricula.cursos', [$estudiante['codigo']])
            ->with('info', 'Matrícula anulada. Puedes volver a elegir tus cursos.');
    }

    /**
     * Normaliza el código: sin espacios, en mayúsculas.
     */
    private function normalizarCodigo(string $codigo): string
    {
        return strtoupper(trim($codigo));
    }
}
