<?php

namespace App\Models;

use CodeIgniter\Model;

class MatriculaModel extends Model
{
    protected $table            = 'matriculas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['estudiante_id', 'curso_id', 'periodo', 'fecha'];

    /**
     * ¿El estudiante ya tiene al menos un curso matriculado en el periodo?
     */
    public function estaMatriculado(int $estudianteId, string $periodo): bool
    {
        return $this->where('estudiante_id', $estudianteId)
            ->where('periodo', $periodo)
            ->countAllResults() > 0;
    }

    /**
     * Cursos en los que el estudiante está matriculado en el periodo.
     *
     * @return array<int, array<string, mixed>>
     */
    public function cursosDeEstudiante(int $estudianteId, string $periodo): array
    {
        return $this->select('cursos.codigo, cursos.nombre, cursos.creditos, cursos.docente, cursos.horario, matriculas.fecha')
            ->join('cursos', 'cursos.id = matriculas.curso_id')
            ->where('matriculas.estudiante_id', $estudianteId)
            ->where('matriculas.periodo', $periodo)
            ->orderBy('cursos.nombre', 'ASC')
            ->findAll();
    }

    /**
     * Cantidad de estudiantes matriculados en un curso dentro del periodo.
     */
    public function contarInscritos(int $cursoId, string $periodo): int
    {
        return $this->where('curso_id', $cursoId)
            ->where('periodo', $periodo)
            ->countAllResults();
    }
}
