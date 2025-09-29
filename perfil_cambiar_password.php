<?php
// perfil_cambiar_password.php
session_start();
require __DIR__.'/conexion.php';

if (empty($_SESSION['id_registro'])) { header('Location: login.php'); exit; }
$id = (int)$_SESSION['id_registro'];

$actual = $_POST['actual'] ?? '';
$nueva  = $_POST['nueva']  ?? '';
$repite = $_POST['repite'] ?? '';

if ($nueva === '' || $repite === '' || $actual === '') {
  header('Location: perfil.php?tab=pass&error=' . urlencode('Completa todos los campos de contraseña.'));
  exit;
}
if ($nueva !== $repite) {
  header('Location: perfil.php?tab=pass&error=' . urlencode('Las contraseñas nuevas no coinciden.'));
  exit;
}

/* --- Si tienes columna contrasena_hash (RECOMENDADO) --- */
$usaHash = false;
$res = mysqli_query($conexion, "SHOW COLUMNS FROM `registro` LIKE 'contrasena_hash'");
if ($res && mysqli_num_rows($res) > 0) $usaHash = true;

if ($usaHash) {
  // obtener hash actual
  $stmt = $conexion->prepare("SELECT contrasena_hash FROM registro WHERE id_registro=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $hash = ($stmt->get_result()->fetch_assoc())['contrasena_hash'] ?? null;
  $stmt->close();

  if (!$hash || !password_verify($actual, $hash)) {
    header('Location: perfil.php?tab=pass&error=' . urlencode('La contraseña actual no es correcta.'));
    exit;
  }

  $nuevoHash = password_hash($nueva, PASSWORD_DEFAULT);
  $stmt = $conexion->prepare("UPDATE registro SET contrasena_hash=? WHERE id_registro=?");
  $stmt->bind_param("si", $nuevoHash, $id);
  $ok = $stmt->execute();
  $stmt->close();

} else {
  // Modo legacy (texto plano en columna `contraseña`)
  $stmt = $conexion->prepare("SELECT `contraseña` FROM registro WHERE id_registro=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $pwd = ($stmt->get_result()->fetch_assoc())['contraseña'] ?? null;
  $stmt->close();

  if ($pwd !== $actual) {
    header('Location: perfil.php?tab=pass&error=' . urlencode('La contraseña actual no es correcta.'));
    exit;
  }

  $stmt = $conexion->prepare("UPDATE registro SET `contraseña`=? WHERE id_registro=?");
  $stmt->bind_param("si", $nueva, $id);
  $ok = $stmt->execute();
  $stmt->close();
}

if ($ok) {
  header('Location: perfil.php?tab=pass&ok=' . urlencode('Contraseña actualizada.'));
  exit;
} else {
  header('Location: perfil.php?tab=pass&error=' . urlencode('No se pudo actualizar la contraseña.'));
  exit;
}
