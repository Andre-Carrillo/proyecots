<?php

namespace App\Models;

use CodeIgniter\Model;

class CursoModel extends Model
{
    protected $table            = 'cursos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['codigo', 'nombre', 'creditos', 'docente', 'vacantes', 'horario'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Lista los cursos junto con la cantidad de estudiantes ya matriculados
     * en el periodo indicado.
     *
     * @return array<int, array<string, mixed>>
     */
    public function conInscritos(string $periodo): array
    {
        $db = $this->db;

        return $this->select('cursos.*')
            ->select(
                '(SELECT COUNT(*) FROM matriculas m
                   WHERE m.curso_id = cursos.id
                     AND m.periodo = ' . $db->escape($periodo) . ') AS inscritos',
                false
            )
            ->orderBy('cursos.nombre', 'ASC')
            ->findAll();
    }
}
