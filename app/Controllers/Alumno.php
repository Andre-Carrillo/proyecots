<?php

namespace App\Controllers;

use App\Models\EstudianteModel;

/**
 * Alta y listado de alumnos.
 *
 *   GET  /alumno           -> listado
 *   GET  /alumno/nuevo     -> formulario de registro (acepta ?codigo=)
 *   POST /alumno/guardar   -> valida y guarda
 */
class Alumno extends BaseController
{
    private EstudianteModel $estudianteModel;

    public function __construct()
    {
        $this->estudianteModel = new EstudianteModel();
    }

    public function index(): string
    {
        return view('alumno/lista', [
            'alumnos' => $this->estudianteModel->orderBy('apellidos', 'ASC')->findAll(),
        ]);
    }

    public function nuevo(): string
    {
        $codigo = strtoupper(trim((string) $this->request->getGet('codigo')));

        return view('alumno/nuevo', [
            'codigo' => old('codigo') ?? $codigo,
        ]);
    }

    public function guardar()
    {
        $datos = [
            'codigo'    => strtoupper(trim((string) $this->request->getPost('codigo'))),
            'dni'       => trim((string) $this->request->getPost('dni')),
            'nombres'   => trim((string) $this->request->getPost('nombres')),
            'apellidos' => trim((string) $this->request->getPost('apellidos')),
            'email'     => trim((string) $this->request->getPost('email')),
            'ciclo'     => trim((string) $this->request->getPost('ciclo')),
        ];

        $reglas = [
            'codigo'    => 'required|regex_match[/^[A-Z0-9]{6,12}$/]|is_unique[estudiantes.codigo]',
            'dni'       => 'required|exact_length[8]|numeric',
            'nombres'   => 'required|max_length[80]',
            'apellidos' => 'required|max_length[80]',
            'email'     => 'permit_empty|valid_email|max_length[120]',
            'ciclo'     => 'required|integer|greater_than[0]|less_than[13]',
        ];

        $mensajes = [
            'codigo' => [
                'required'    => 'El código es obligatorio.',
                'regex_match' => 'El código debe tener entre 6 y 12 caracteres alfanuméricos.',
                'is_unique'   => 'Ese código ya está registrado.',
            ],
            'dni' => [
                'required'     => 'El DNI es obligatorio.',
                'exact_length' => 'El DNI debe tener 8 dígitos.',
                'numeric'      => 'El DNI solo admite números.',
            ],
            'nombres'   => ['required' => 'Los nombres son obligatorios.'],
            'apellidos' => ['required' => 'Los apellidos son obligatorios.'],
            'email'     => ['valid_email' => 'El correo no es válido.'],
            'ciclo'     => [
                'required'     => 'El ciclo es obligatorio.',
                'integer'      => 'El ciclo debe ser un número.',
                'greater_than' => 'El ciclo debe estar entre 1 y 12.',
                'less_than'    => 'El ciclo debe estar entre 1 y 12.',
            ],
        ];

        if (! $this->validateData($datos, $reglas, $mensajes)) {
            return redirect()->back()->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $this->estudianteModel->insert([
            'codigo'    => $datos['codigo'],
            'dni'       => $datos['dni'],
            'nombres'   => $datos['nombres'],
            'apellidos' => $datos['apellidos'],
            'email'     => $datos['email'] === '' ? null : $datos['email'],
            'ciclo'     => (int) $datos['ciclo'],
            'estado'    => 'activo',
        ]);

        return redirect()->route('matricula.cursos', [$datos['codigo']])
            ->with('success', 'Alumno registrado. Ahora puedes elegir tus cursos.');
    }
}
