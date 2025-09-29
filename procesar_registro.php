<?php
// procesar_registro.php
session_start();
require __DIR__ . '/conexion.php';

function validar_dui_real(string $dui): bool {
    // Debe venir como 8 dígitos, guion, 1 dígito
    if (!preg_match('/^\d{8}-\d$/', $dui)) return false;

    // NO convertir a entero. Trabajar como string.
    $num8 = substr($dui, 0, 8);   // "06070488"
    $kv   = (int)substr($dui, 9, 1);

    $pesos = [9,8,7,6,5,4,3,2];
    $suma  = 0;
    for ($i = 0; $i < 8; $i++) {
        $suma += ((int)$num8[$i]) * $pesos[$i];
    }
    $calc = (10 - ($suma % 10)) % 10;
    return $calc === $kv;
}



if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registro.php?error=Solicitud inválida");
    exit();
}

// Sanitizar (no apliques htmlspecialchars a password)
function validacion($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$primer_nombre    = validacion($_POST['primer_nombre']    ?? '');
$segundo_nombre   = validacion($_POST['segundo_nombre']   ?? '');
$primer_apellido  = validacion($_POST['primer_apellido']  ?? '');
$segundo_apellido = validacion($_POST['segundo_apellido'] ?? '');
$dui              = validacion($_POST['dui']              ?? '');
$password         = $_POST['password'] ?? ''; // <- sin htmlspecialchars

// Validaciones (ajusta si 2º nombre/apellido no son obligatorios)
if ($primer_nombre === '')   { header("Location: registro.php?error=El primer nombre es requerido"); exit(); }
if ($segundo_nombre === '')  { header("Location: registro.php?error=El segundo nombre es requerido"); exit(); }
if ($primer_apellido === '') { header("Location: registro.php?error=El primer apellido es requerido"); exit(); }
if ($segundo_apellido === ''){ header("Location: registro.php?error=El segundo apellido es requerido"); exit(); }
if ($dui === '')             { header("Location: registro.php?error=El DUI es requerido"); exit(); }
if ($password === '')        { header("Location: registro.php?error=La contraseña es requerida"); exit(); }

$dui = trim($_POST['dui'] ?? '');

if (!validar_dui_real($dui)) {
    header("Location: registro.php?error=" . urlencode("DUI inválido (formato o dígito verificador incorrecto)"));
    exit();
}

// Verificar si el DUI ya existe (consulta preparada)
$sql = "SELECT 1 FROM registro WHERE numero_dui = ?";
$stmt = mysqli_prepare($conexion, $sql);
if (!$stmt) {
    header("Location: registro.php?error=Error interno (stmt1)");
    exit();
}




mysqli_stmt_bind_param($stmt, "s", $dui);
mysqli_stmt_execute($stmt);
$dup = mysqli_stmt_get_result($stmt);
if (mysqli_fetch_row($dup)) {
    mysqli_stmt_close($stmt);
    header("Location: registro.php?error=" . urlencode("El DUI $dui ya está registrado"));
    exit();
}
mysqli_stmt_close($stmt);

// Insertar nuevo usuario (en tu BD actual usas contraseña en texto plano)
// RECOMENDADO: migrar a password_hash() pronto.
$sql = "INSERT INTO registro (primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, numero_dui, `contraseña`)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conexion, $sql);
if (!$stmt) {
    header("Location: registro.php?error=Error interno (stmt2)");
    exit();
}
mysqli_stmt_bind_param($stmt, "ssssss",
    $primer_nombre, $segundo_nombre, $primer_apellido, $segundo_apellido, $dui, $password
);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
    mysqli_stmt_close($stmt);
    header("Location: registro.php?error=Error al registrar. Inténtalo de nuevo más tarde");
    exit();
}

// ✅ AUTO-LOGIN
$id_registro = mysqli_insert_id($conexion);
mysqli_stmt_close($stmt);

// Regenera el id de sesión por seguridad
session_regenerate_id(true);

// Variables de sesión coherentes con tu app
$_SESSION['id_registro']     = (int)$id_registro;
$_SESSION['dui']             = $dui;
$_SESSION['primer_nombre']   = $primer_nombre;
$_SESSION['primer_apellido'] = $primer_apellido;







// Redirige adentro del sistema
header("Location: inicio.php?success=" . urlencode("¡Registro exitoso! Bienvenido(a)."));
exit();
