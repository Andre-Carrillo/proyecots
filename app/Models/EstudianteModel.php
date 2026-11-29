<?php

namespace App\Models;

use CodeIgniter\Model;

class EstudianteModel extends Model
{
    protected $table            = 'estudiantes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['codigo', 'dni', 'nombres', 'apellidos', 'email', 'ciclo', 'estado'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Busca un estudiante activo por su código de matrícula.
     */
    public function buscarPorCodigo(string $codigo): ?array
    {
        return $this->where('codigo', $codigo)
            ->where('estado', 'activo')
            ->first();
    }
}
