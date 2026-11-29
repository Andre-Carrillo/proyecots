-- =====================================================================
--  Sistema de Matrícula - Base de datos
--  Motor: MySQL / MariaDB (XAMPP)
--  Periodo fijo: 2027-1
-- =====================================================================

DROP DATABASE IF EXISTS matricula_db;
CREATE DATABASE matricula_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE matricula_db;

-- Forzar UTF-8 en la conexión del cliente (evita acentos dobles tipo "MatemÃ¡tica")
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Estudiantes registrados
-- ---------------------------------------------------------------------
CREATE TABLE estudiantes (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo     VARCHAR(12)  NOT NULL,
    dni        CHAR(8)      NOT NULL,
    nombres    VARCHAR(80)  NOT NULL,
    apellidos  VARCHAR(80)  NOT NULL,
    email      VARCHAR(120) DEFAULT NULL,
    ciclo      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    estado     ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    created_at DATETIME DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_estudiantes_codigo (codigo)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- ---------------------------------------------------------------------
-- Oferta de cursos
-- ---------------------------------------------------------------------
CREATE TABLE cursos (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo     VARCHAR(10)  NOT NULL,
    nombre     VARCHAR(120) NOT NULL,
    creditos   TINYINT UNSIGNED NOT NULL DEFAULT 3,
    docente    VARCHAR(120) NOT NULL,
    vacantes   SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    created_at DATETIME DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_cursos_codigo (codigo)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- ---------------------------------------------------------------------
-- Matrículas: un registro por (estudiante, curso, periodo)
-- ---------------------------------------------------------------------
CREATE TABLE matriculas (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    estudiante_id INT UNSIGNED NOT NULL,
    curso_id      INT UNSIGNED NOT NULL,
    periodo       VARCHAR(10)  NOT NULL DEFAULT '2027-1',
    fecha         DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_matriculas_estudiante_curso_periodo (estudiante_id, curso_id, periodo),
    KEY idx_matriculas_curso_periodo (curso_id, periodo),
    CONSTRAINT fk_matriculas_estudiante
        FOREIGN KEY (estudiante_id) REFERENCES estudiantes (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_matriculas_curso
        FOREIGN KEY (curso_id) REFERENCES cursos (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- =====================================================================
-- Datos de prueba
-- =====================================================================

INSERT INTO cursos (id, codigo, nombre, creditos, docente, vacantes, created_at, updated_at) VALUES
(1, 'IS-101', 'Programación I',          4, 'Ing. Carlos Ramírez Soto',   30, NOW(), NOW()),
(2, 'IS-102', 'Base de Datos I',          4, 'Ing. Rosa Delgado Paredes',  25, NOW(), NOW()),
(3, 'IS-201', 'Desarrollo Web',           3, 'Ing. Jorge Salazar Vega',    20, NOW(), NOW()),
(4, 'IS-202', 'Ingeniería de Software',   3, 'Ing. Patricia Ruiz Cano',    25, NOW(), NOW()),
(5, 'MA-101', 'Matemática Discreta',      4, 'Lic. Miguel Ángel Torres',   35, NOW(), NOW()),
(6, 'IS-301', 'Redes de Computadoras',    3, 'Ing. Fernando Ayala Ríos',    1, NOW(), NOW());

INSERT INTO estudiantes (id, codigo, dni, nombres, apellidos, email, ciclo, estado, created_at, updated_at) VALUES
(1, '20240001', '74581236', 'María Fernanda', 'Quispe Ramos',    'maria.quispe@correo.edu.pe',   5, 'activo',   NOW(), NOW()),
(2, '20240002', '70123456', 'José Carlos',    'Huamán Torres',   'jose.huaman@correo.edu.pe',    3, 'activo',   NOW(), NOW()),
(3, '20240003', '76543210', 'Ana Lucía',      'Flores Mendoza',  'ana.flores@correo.edu.pe',     5, 'activo',   NOW(), NOW()),
(4, '20240004', '79998888', 'Luis Alberto',   'Paredes Chávez',  'luis.paredes@correo.edu.pe',   1, 'inactivo', NOW(), NOW());

-- Caso "registrado y matriculado": 20240001 (3 cursos) y 20240003 (2 cursos)
-- Caso "registrado, no matriculado": 20240002
-- Caso "NO EXISTE": cualquier otro código (ej. 20249999) o un estudiante inactivo (20240004)

INSERT INTO matriculas (estudiante_id, curso_id, periodo, fecha) VALUES
(1, 1, '2027-1', '2026-11-10 09:15:00'),
(1, 2, '2027-1', '2026-11-10 09:15:00'),
(1, 3, '2027-1', '2026-11-10 09:15:00'),
(3, 4, '2027-1', '2026-11-11 10:40:00'),
(3, 6, '2027-1', '2026-11-11 10:40:00');
