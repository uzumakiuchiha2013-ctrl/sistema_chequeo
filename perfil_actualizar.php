<?php

// perfil_actualizar.php
session_start();
require __DIR__.'/conexion.php';

if (empty($_SESSION['id_registro'])) { header('Location: login.php'); exit; }
$id = (int)$_SESSION['id_registro'];

function clean($v){ return htmlspecialchars(stripslashes(trim($v ?? ''))); }

$pn = clean($_POST['primer_nombre'] ?? '');
$sn = clean($_POST['segundo_nombre'] ?? '');
$pa = clean($_POST['primer_apellido'] ?? '');
$sa = clean($_POST['segundo_apellido'] ?? '');

if ($pn==='' || $sn==='' || $pa==='' || $sa==='') {
  header('Location: perfil.php?error=' . urlencode('Completa todos los campos.'));
  exit;
}

// manejar foto
$fotoRuta = null;
if (!empty($_FILES['foto']['name'])) {
  $f = $_FILES['foto'];
  if ($f['error'] === UPLOAD_ERR_OK) {
    $mime = mime_content_type($f['tmp_name']);
    $ok = ['image/jpeg'=>'jpg','image/png'=>'png'];
    if (!isset($ok[$mime])) {
      header('Location: perfil.php?error=' . urlencode('La foto debe ser JPG o PNG.'));
      exit;
    }
    if ($f['size'] > 2*1024*1024) {
      header('Location: perfil.php?error=' . urlencode('La foto no puede exceder 2 MB.'));
      exit;
    }
    $ext = $ok[$mime];
    $dir = __DIR__.'/uploads/perfiles';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $name = 'perfil_'.$id.'_'.time().'.'.$ext;
    $dest = $dir.'/'.$name;
    if (!move_uploaded_file($f['tmp_name'], $dest)) {
      header('Location: perfil.php?error=' . urlencode('No se pudo guardar la foto.'));
      exit;
    }
    $fotoRuta = 'uploads/perfiles/'.$name;
  }
}

// actualizar
if ($fotoRuta) {
  $sql = "UPDATE registro SET primer_nombre=?, segundo_nombre=?, primer_apellido=?, segundo_apellido=?, foto_perfil=? WHERE id_registro=?";
  $stmt = $conexion->prepare($sql);
  $stmt->bind_param("sssssi", $pn, $sn, $pa, $sa, $fotoRuta, $id);
} else {
  $sql = "UPDATE registro SET primer_nombre=?, segundo_nombre=?, primer_apellido=?, segundo_apellido=? WHERE id_registro=?";
  $stmt = $conexion->prepare($sql);
  $stmt->bind_param("ssssi", $pn, $sn, $pa, $sa, $id);
}
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
  // refrescar nombre en sesión (opcional)
  $_SESSION['primer_nombre'] = $pn;
  $_SESSION['primer_apellido'] = $pa;
  header('Location: perfil.php?ok=' . urlencode('Datos actualizados correctamente.'));
} else {
  header('Location: perfil.php?error=' . urlencode('No se pudo actualizar.'));
}
