<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Página principal -> formulario de matrícula
$routes->get('/', 'Matricula::index');

// 1) Formulario que recibe el código de matrícula
$routes->get('matricula', 'Matricula::index', ['as' => 'matricula.index']);
$routes->post('matricula/buscar', 'Matricula::buscar', ['as' => 'matricula.buscar']);

// 2) El controlador decide el estado del estudiante
$routes->get('matricula/estado/(:segment)', 'Matricula::estado/$1', ['as' => 'matricula.estado']);

// 3) Registrado pero NO matriculado -> apartado de matrícula de cursos
$routes->get('matricula/cursos/(:segment)', 'Matricula::cursos/$1', ['as' => 'matricula.cursos']);
$routes->post('matricula/registrar', 'Matricula::registrar', ['as' => 'matricula.registrar']);

// 4) Registrado y matriculado -> cursos en los que está matriculado
$routes->get('matricula/mis-cursos/(:segment)', 'Matricula::misCursos/$1', ['as' => 'matricula.misCursos']);

// 5) Anular matrícula (POST + CSRF)
$routes->post('matricula/anular/(:segment)', 'Matricula::anular/$1', ['as' => 'matricula.anular']);

// 6) Alumnos: listado y registro
$routes->get('alumno', 'Alumno::index', ['as' => 'alumno.index']);
$routes->get('alumno/nuevo', 'Alumno::nuevo', ['as' => 'alumno.nuevo']);
$routes->post('alumno/guardar', 'Alumno::guardar', ['as' => 'alumno.guardar']);
