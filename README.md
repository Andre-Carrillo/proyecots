# Sistema de Matrícula — UNMSM

**Universidad Nacional Mayor de San Marcos**
Facultad de Ciencias Matemáticas
Escuela Profesional de **Matemática Aplicada (Computación Científica)**

Formulario de matrícula que, a partir del **código de matrícula** de un estudiante,
decide entre tres estados posibles para el periodo fijo **2027-1**:

| Situación del código | Resultado |
|---|---|
| No está registrado (o está inactivo) | Vista **NO EXISTE** |
| Registrado, pero sin cursos en el periodo | Apartado **Matrícula de cursos** (selección de cursos) |
| Registrado y con cursos en el periodo | Vista **Mis cursos matriculados** |

## Stack

- **XAMPP 8.2.12** (Apache + MariaDB/MySQL + PHP 8.2) en `/opt/lampp`
- **CodeIgniter 4.6.5** (compatible con PHP 8.2)
- Bootstrap 5 por CDN
- Base de datos `matricula_db` (MySQL)

> ¿Por qué CI 4.6 y no 4.7? CI 4.7 exige PHP 8.3 y el XAMPP más reciente para
> Linux trae PHP 8.2, así que el proyecto está fijado a 4.6.5 y a
> `laminas-escaper 2.18` para que corra sin cambios en XAMPP.

## Puesta en marcha

```bash
sudo /opt/lampp/lampp start                                   # Apache + MySQL
/opt/lampp/bin/mysql --default-character-set=utf8mb4 -u root < bd/matricula.sql
```

Abrir: **http://127.0.0.1/proyecots/public/**

### Datos demo

- 84 estudiantes registrados (79 activos, 4 inactivos)
- 14 cursos de la carrera, dictados por **doctores** (Dr. / Dra.)
- 348 matrículas del periodo 2027-1, con 3 cursos ya **sin vacantes**

| Código | Estado |
|---|---|
| `20210123` | Registrado y matriculado (3 cursos, 13 créditos) |
| `20210789` | Registrado y matriculado (6 cursos, 24 créditos) |
| `20210456` | Registrado, **NO** matriculado |
| `20210999` | Registrado pero inactivo → **NO EXISTE** |
| `20219999` | **NO EXISTE** |

## Estructura (MVC)

```
app/
├── Config/
│   ├── App.php              # $baseURL = http://127.0.0.1/proyecots/public/
│   ├── Database.php         # root / sin contraseña / matricula_db
│   ├── Matricula.php        # periodo 2027-1, universidad/facultad/escuela, máx. 6 cursos
│   ├── Filters.php          # protección CSRF activa
│   └── Routes.php           # rutas del flujo
├── Controllers/
│   ├── BaseController.php   # helpers form, url, html
│   ├── Matricula.php        # index, buscar, estado, cursos, registrar, anular, misCursos
│   └── Alumno.php           # listado, formulario y registro de alumnos
├── Models/
│   ├── EstudianteModel.php  # buscarPorCodigo()
│   ├── CursoModel.php       # conInscritos() (vacantes por periodo)
│   └── MatriculaModel.php   # estaMatriculado(), cursosDeEstudiante(), contarInscritos()
└── Views/
    ├── layout/main.php      # plantilla UNMSM (Bootstrap 5)
    ├── matricula/
    │   ├── form.php         # formulario del código
    │   ├── no_existe.php    # caso 1
    │   ├── cursos.php       # caso 2
    │   └── mis_cursos.php   # caso 3
    └── alumno/
        ├── lista.php        # listado de alumnos
        └── nuevo.php        # alta de alumno
bd/
└── matricula.sql            # esquema + datos demo UNMSM
tests/
└── smoke.sh                 # 43 comprobaciones del flujo completo
```

## Rutas

| Método | Ruta | Acción |
|---|---|---|
| GET | `/matricula` | Formulario del código |
| POST | `/matricula/buscar` | Valida el código y redirige |
| GET | `/matricula/estado/{codigo}` | Decide el estado (1, 2 o 3) |
| GET | `/matricula/cursos/{codigo}` | Matrícula de cursos |
| POST | `/matricula/registrar` | Guarda la matrícula (transacción) |
| GET | `/matricula/mis-cursos/{codigo}` | Cursos matriculados |
| POST | `/matricula/anular/{codigo}` | Anula la matrícula del periodo |
| GET | `/alumno` | Listado de alumnos |
| GET | `/alumno/nuevo` | Formulario de registro (acepta `?codigo=`) |
| POST | `/alumno/guardar` | Valida y registra al alumno |

### Cómo se decide el estado

```php
// app/Controllers/Matricula.php -> estado()
$estudiante = $this->estudianteModel->buscarPorCodigo($codigo);   // solo activos

if ($estudiante === null) {                       // 1) NO EXISTE
    return view('matricula/no_existe', ...);
}

if (! $this->matriculaModel->estaMatriculado($id, '2027-1')) {     // 2) registrado, sin matrícula
    return redirect()->route('matricula.cursos', [$codigo]);
}

return redirect()->route('matricula.misCursos', [$codigo]);        // 3) matriculado
```

## Reglas de negocio

- El código se normaliza (sin espacios, en mayúsculas) y se valida: 6–12 caracteres alfanuméricos.
- Solo estudiantes con `estado = 'activo'` pueden matricularse.
- Un estudiante no puede matricularse dos veces en el mismo periodo.
- Máximo 6 cursos por matrícula (`Config\Matricula::$maxCursos`).
- No se permiten matrículas si el curso ya no tiene vacantes.
- La matrícula se guarda en una transacción: si falla un curso, no se guarda ninguno.
- Restricción `UNIQUE (estudiante_id, curso_id, periodo)` en la base de datos.
- Protección CSRF en todos los formularios (incluido el alta de alumnos y la anulación).

## Base de datos

```
estudiantes (id, codigo UNIQUE, dni, nombres, apellidos, email, ciclo, estado)
cursos      (id, codigo UNIQUE, nombre, creditos, docente, vacantes, horario)
matriculas  (id, estudiante_id FK, curso_id FK, periodo, fecha,
             UNIQUE(estudiante_id, curso_id, periodo))
```

## Pruebas automáticas

```bash
bash tests/smoke.sh
```

Recarga los datos demo y valida 43 comprobaciones: los tres estados, validaciones,
transacción, vacantes, doble matrícula, CSRF, normalización del código, alta de
alumnos, anulación de matrícula y que los formularios apunten a la URL base correcta.

## Notas

- El repositorio incluye `vendor/` a propósito, para que el proyecto corra en XAMPP
  sin necesidad de instalar Composer. Si prefieres el repo "limpio", borra `vendor/`
  y ejecuta `composer install`.
- `$baseURL` **debe terminar con `/`**; si cambias de carpeta, actualízalo en `app/Config/App.php`.
- `$indexPage = ''` porque Apache quita `index.php` con el `.htaccess` de `public/`.
- El CSS de Bootstrap se carga por CDN (requiere internet). Sin internet, copia
  `bootstrap.min.css` a `public/assets/` y cambia el `<link>` del layout.
- XAMPP en Linux corre Apache como usuario `daemon`; `writable/` necesita permisos de escritura.
- Los acentos se importan bien porque `bd/matricula.sql` incluye `SET NAMES utf8mb4`.
