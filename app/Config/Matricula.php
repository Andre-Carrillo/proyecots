<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Configuración propia del sistema de matrícula.
 */
class Matricula extends BaseConfig
{
    /**
     * Periodo académico fijo que se usa en todo el sistema.
     */
    public string $periodo = '2027-1';

    /**
     * Datos institucionales que se muestran en las vistas.
     */
    public string $universidad = 'Universidad Nacional Mayor de San Marcos';
    public string $facultad    = 'Facultad de Ciencias Matemáticas';
    public string $escuela     = 'Matemática Aplicada (Computación Científica)';

    /**
     * Cantidad máxima de cursos que un estudiante puede matricular.
     */
    public int $maxCursos = 6;
}
