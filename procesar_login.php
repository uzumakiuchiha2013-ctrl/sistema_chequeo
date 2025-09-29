<?php
session_start();
include ("conexion.php");

if (isset($_POST['dui']) && isset($_POST['password'])) {

    function validacion($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $Dui = validacion($_POST['dui']);
    $Password = validacion($_POST['password']);

    if (empty($Dui)) {
        header("Location: login.php?error=El DUI es requerido");
        exit();
    } elseif (empty($Password)) {
        header("Location: login.php?error=La contraseña es requerida");
        exit();
    } else {
        // Consulta preparada
        $sql = "SELECT id_registro, numero_dui, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, contraseña
                FROM registro
                WHERE numero_dui = ? AND contraseña = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $Dui, $Password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // ✅ Variables de sesión consistentes
            $_SESSION['id_registro'] = (int)$row['id_registro']; // usa esto como "user_id"
            $_SESSION['dui']         = $row['numero_dui'];

            // (opcionales, por si quieres mostrarlas en el header)
            $_SESSION['primer_nombre']   = $row['primer_nombre'];
            $_SESSION['primer_apellido'] = $row['primer_apellido'];

            header("Location: inicio.php");
            exit();
        } else {
            header("Location: login.php?error=DUI o contraseña incorrectos");
            exit();
        }
    }
} else {
    header("Location: login.php");
    exit();
}
