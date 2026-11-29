#!/usr/bin/env bash
# =====================================================================
#  Prueba de humo del flujo de matrícula (necesita XAMPP corriendo)
#  Uso:  bash tests/smoke.sh
# =====================================================================
set -uo pipefail

BASE="${BASE_URL:-http://127.0.0.1/proyecots/public}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
MYSQL="/opt/lampp/bin/mysql"
JAR="$(mktemp)"
PASS=0
FAIL=0

ok()  { echo "  OK    $1"; PASS=$((PASS + 1)); }
bad() { echo "  FALLO $1"; FAIL=$((FAIL + 1)); }
check() { if grep -qF "$2" <<< "$3"; then ok "$1"; else bad "$1"; fi; }

token() { grep -oP 'name="csrf_test_name" value="\K[^"]+' <<< "$1" | head -1; }
get()   { curl -s -b "$JAR" -c "$JAR" "$BASE$1"; }
post()  { local path="$1"; shift; curl -s -o /dev/null -w '%{http_code} %{redirect_url}' -b "$JAR" -c "$JAR" -d "$*" "$BASE$path"; }

[ -x "$MYSQL" ] || { echo "No se encontró $MYSQL (¿XAMPP instalado?)"; exit 1; }

echo "== Restaurando datos de prueba =="
"$MYSQL" --default-character-set=utf8mb4 -u root < "$ROOT/bd/matricula.sql" || exit 1
ok "Base de datos matricula_db recargada"

echo "== 1. Formulario inicial =="
form=$(get /matricula)
check "GET /matricula responde con el formulario" "Código de matrícula" "$form"
tok=$(token "$form")
[ -n "$tok" ] && ok "El formulario incluye token CSRF" || bad "Falta token CSRF"
check "El action del formulario apunta a la URL base correcta" "action=\"$BASE/matricula/buscar\"" "$form"

echo "== 2. Código que NO EXISTE =="
action=$(grep -oP '<form action="\K[^"]+' <<< "$form")
r=$(post "${action#"$BASE"}" "csrf_test_name=$tok&codigo=20249999")
check "POST buscar inexistente redirige a /estado/20249999" "/matricula/estado/20249999" "$r"
check "La vista muestra NO EXISTE" "NO EXISTE" "$(get /matricula/estado/20249999)"

echo "== 3. Código inactivo (también NO EXISTE) =="
tok=$(token "$(get /matricula)")
r=$(post /matricula/buscar "csrf_test_name=$tok&codigo=20240004")
check "Estudiante inactivo -> NO EXISTE" "NO EXISTE" "$(get /matricula/estado/20240004)"

echo "== 4. Registrado NO matriculado =="
tok=$(token "$(get /matricula)")
r=$(post /matricula/buscar "csrf_test_name=$tok&codigo=20240002")
check "Redirige a estado/20240002" "/matricula/estado/20240002" "$r"
r2=$(curl -s -o /dev/null -w '%{redirect_url}' -b "$JAR" -c "$JAR" "$BASE/matricula/estado/20240002")
check "estado -> apartado de cursos" "/matricula/cursos/20240002" "$r2"
cursos=$(get /matricula/cursos/20240002)
check "Muestra el apartado 'Matrícula de cursos'" "Matrícula de cursos" "$cursos"
check "Muestra el estado REGISTRADO - NO MATRICULADO" "REGISTRADO - NO MATRICULADO" "$cursos"
check "Lista el curso Base de Datos I" "Base de Datos I" "$cursos"
check "Marca el curso sin vacantes (IS-301)" "Sin vacantes" "$cursos"
check "El action de matrícula apunta a la URL base correcta" "action=\"$BASE/matricula/registrar\"" "$cursos"

echo "== 5. Validación: matricular sin cursos =="
r=$(post /matricula/registrar "csrf_test_name=$(token "$cursos")&codigo=20240002")
check "Sin cursos redirige de vuelta a cursos" "/matricula/cursos/20240002" "$r"
check "Muestra el mensaje de error" "al menos un curso" "$(get /matricula/cursos/20240002)"

echo "== 6. Matricular cursos (ids 1 y 5) =="
page=$(get /matricula/cursos/20240002)
tok=$(token "$page")
action=$(grep -oP '<form action="\K[^"]+' <<< "$page")
r=$(post "${action#"$BASE"}" "csrf_test_name=$tok&codigo=20240002&cursos[]=1&cursos[]=5")
check "Redirige a mis-cursos/20240002" "/matricula/mis-cursos/20240002" "$r"
page=$(get /matricula/mis-cursos/20240002)
check "Muestra estado MATRICULADO" "MATRICULADO" "$page"
check "Aparece Programación I" "Programación I" "$page"
check "Aparece Matemática Discreta" "Matemática Discreta" "$page"
check "Muestra mensaje de éxito" "Matrícula registrada correctamente" "$page"
check "Total de cursos = 2" "Total de cursos: 2" "$page"

echo "== 7. Estudiante ya matriculado (20240001) =="
tok=$(token "$(get /matricula)")
r=$(post /matricula/buscar "csrf_test_name=$tok&codigo=20240001")
check "Redirige a estado/20240001" "/matricula/estado/20240001" "$r"
page=$(get /matricula/mis-cursos/20240001)
check "Muestra sus 3 cursos" "Total de cursos: 3" "$page"
check "Créditos totales 11" ">11<" "$page"

echo "== 8. No permitir doble matrícula =="
r=$(post /matricula/registrar "csrf_test_name=$(token "$(get /matricula)")&codigo=20240001&cursos[]=1")
check "Redirige a mis-cursos con aviso" "/matricula/mis-cursos/20240001" "$r"
check "Aviso de matrícula existente" "Ya tienes una matrícula registrada" "$(get /matricula/mis-cursos/20240001)"

echo "== 9. Código en minúsculas y con espacios =="
tok=$(token "$(get /matricula)")
r=$(post /matricula/buscar "csrf_test_name=$tok&codigo=%20%2020240002%20")
check "Normaliza a 20240002" "/matricula/estado/20240002" "$r"

echo "== 10. Protección CSRF =="
code=$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR" -d "codigo=20240001" "$BASE/matricula/buscar")
check "POST sin token CSRF no llega al controlador" "303" "$code"

echo "== 11. Listado de alumnos =="
lista=$(get /alumno)
check "GET /alumno responde con el listado" "Quispe Ramos" "$lista"
check "Incluye el botón 'Registrar alumno'" "Registrar alumno" "$lista"

echo "== 12. Registrar un alumno nuevo =="
nuevo=$(get "/alumno/nuevo?codigo=20259999")
check "El formulario precarga el código" 'value="20259999"' "$nuevo"
action=$(grep -oP '<form action="\K[^"]+' <<< "$nuevo")
check "El action apunta a la URL base correcta" "$BASE/alumno/guardar" "$action"
tok=$(token "$nuevo")
r=$(post "${action#"$BASE"}" "csrf_test_name=$tok&codigo=20259999&dni=71234567&nombres=Pedro&apellidos=Vega Rojas&email=pedro@correo.edu.pe&ciclo=2")
check "Redirige al apartado de matrícula del nuevo alumno" "/matricula/cursos/20259999" "$r"
check "El nuevo alumno puede matricularse" "REGISTRADO - NO MATRICULADO" "$(get /matricula/cursos/20259999)"

echo "== 13. Validación al registrar alumno =="
nuevo=$(get /alumno/nuevo)
tok=$(token "$nuevo")
r=$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' -e "$BASE/alumno/nuevo" -b "$JAR" -c "$JAR" \
    -d "csrf_test_name=$tok&codigo=20240001&dni=123&nombres=&apellidos=&email=no-es-correo&ciclo=99" \
    "$BASE/alumno/guardar")
check "Vuelve al formulario" "/alumno/nuevo" "$r"
page=$(get /alumno/nuevo)
check "Muestra el error de DNI" "DNI debe tener 8" "$page"
check "Muestra el error de código duplicado" "ya está registrado" "$page"

echo "== 14. Anular matrícula =="
page=$(get /matricula/mis-cursos/20240001)
check "Muestra el botón 'Anular matrícula'" "Anular matrícula" "$page"
action=$(grep -oP '<form action="\K[^"]+' <<< "$page" | head -1)
check "El action de anular usa la URL base correcta" "$BASE/matricula/anular/20240001" "$action"
tok=$(token "$page")
r=$(post "${action#"$BASE"}" "csrf_test_name=$tok")
check "Redirige al apartado de cursos tras anular" "/matricula/cursos/20240001" "$r"
check "El alumno puede volver a matricularse" "REGISTRADO - NO MATRICULADO" "$(get /matricula/cursos/20240001)"

echo "== 15. Restaurando datos demo =="
"$MYSQL" --default-character-set=utf8mb4 -u root < "$ROOT/bd/matricula.sql" && ok "Datos de prueba restaurados" || bad "No se pudieron restaurar los datos"

rm -f "$JAR"
echo
echo "RESULTADO: $PASS correctas, $FAIL fallidas"
[ "$FAIL" -eq 0 ]
