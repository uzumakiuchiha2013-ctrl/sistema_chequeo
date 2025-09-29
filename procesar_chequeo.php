<?php
session_start();
if (!isset($_SESSION['id_registro'])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");
$id_usuario = $_SESSION['id_registro'];

// Inicializar array de errores
$_SESSION['errores'] = [];
$errores = &$_SESSION['errores'];

// Función para validar fechas
function validarFecha($fecha, $campo) {
    global $errores;
    if (!DateTime::createFromFormat('Y-m-d', $fecha)) {
        $errores[] = "Formato de fecha inválido en $campo (Use AAAA-MM-DD)";
        return false;
    }
    return true;
}

// Validación de campos requeridos
$camposRequeridos = [
    'primer_nombre', 'primer_apellido', 'fecha_nacimiento',
    'dui', 'fecha_expiracion', 'nacionalidad', 'frontera',
    'fecha_salida', 'fecha_regreso'
];

foreach ($camposRequeridos as $campo) {
    if (empty($_POST[$campo])) {
        $errores[] = "El campo " . str_replace('_', ' ', $campo) . " es requerido";
    }
}

// Validación de DUI
if (!empty($_POST['dui']) && !preg_match('/^\d{8}-\d{1}$/', $_POST['dui'])) {
    $errores[] = "Formato de DUI inválido (Debe ser 00000000-0)";
}

// Validación de fechas
validarFecha($_POST['fecha_nacimiento'], "fecha de nacimiento");
validarFecha($_POST['fecha_expiracion'], "fecha de expiración del DUI");
validarFecha($_POST['fecha_salida'], "fecha de salida");
validarFecha($_POST['fecha_regreso'], "fecha de regreso");

// Validación de vehículo
if (!empty($_POST['lleva_vehiculo']) && $_POST['lleva_vehiculo'] == "1") {
    $camposVehiculo = [
        'placa_vehiculo' => 'La placa del vehículo es requerida',
        'tarjeta_circulacion' => 'La tarjeta de circulación es requerida',
        'licencia_conducir' => 'La licencia de conducir es requerida'
    ];
    
    foreach ($camposVehiculo as $campo => $mensaje) {
        if (empty($_POST[$campo])) {
            $errores[] = $mensaje;
        }
    }
}

// Si hay errores, redirigir
if (!empty($errores)) {
    $_SESSION['datos_formulario'] = $_POST;
    header("Location: chequeo.php?error=validacion");
    exit();
}

// Función para generar código único de trámite
function generarCodigoTramite($conexion) {
    $max_intentos = 20;
    $intentos = 0;
    
    do {
        $codigo = 'TR-' . date('Ymd') . '-' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        
        $query = "SELECT 1 FROM tramite WHERE codigo = ? LIMIT 1";
        $stmt = mysqli_prepare($conexion, $query);
        mysqli_stmt_bind_param($stmt, "s", $codigo);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $existe = mysqli_stmt_num_rows($stmt);
        mysqli_stmt_close($stmt);
        
        $intentos++;
        
        if ($intentos >= $max_intentos) {
            $codigo = 'TR-' . uniqid(mt_rand(), true);
            break;
        }
        
    } while ($existe > 0);
    
    return $codigo;
}

mysqli_begin_transaction($conexion);

try {
    // Paso 1: Generar código único SOLO una vez
    $codigo_tramite = generarCodigoTramite($conexion);

    // Paso 2: Insertar transporte si corresponde
    $id_transporte = null;
    if (!empty($_POST['lleva_vehiculo']) && $_POST['lleva_vehiculo'] == "1") {
        $query = "INSERT INTO transporte (placa, tarjeta_circulacion, licencia) 
                  VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conexion, $query);
        mysqli_stmt_bind_param($stmt, "sss", 
            $_POST['placa_vehiculo'],
            $_POST['tarjeta_circulacion'],
            $_POST['licencia_conducir']);
        mysqli_stmt_execute($stmt);
        $id_transporte = mysqli_insert_id($conexion);
    }

    // Paso 3: Preparar variables para chequeo
    $primer_nombre    = $_POST['primer_nombre'];
    $segundo_nombre   = isset($_POST['segundo_nombre']) ? $_POST['segundo_nombre'] : '';
    $primer_apellido  = $_POST['primer_apellido'];
    $segundo_apellido = isset($_POST['segundo_apellido']) ? $_POST['segundo_apellido'] : '';
    $dui              = $_POST['dui'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $fecha_expiracion = $_POST['fecha_expiracion'];
    $fecha_salida     = $_POST['fecha_salida'];
    $fecha_regreso    = $_POST['fecha_regreso'];
    $id_frontera      = (int)$_POST['frontera'];
    $id_transporte    = $id_transporte; // puede ser null
    $id_usuario       = $id_usuario;
    $codigo           = $codigo_tramite;

    // Paso 4: Insertar en chequeo con el MISMO código
    $query_chequeo = "INSERT INTO chequeo (
        primer_nombre, segundo_nombre, primer_apellido, segundo_apellido,
        numero_dui, fecha_nacimiento, fecha_expiracion,
        fecha_salida, fecha_regreso, id_frontera, id_transporte, id_registro, codigo
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $query_chequeo);
    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssiiis",
        $primer_nombre,
        $segundo_nombre,
        $primer_apellido,
        $segundo_apellido,
        $dui,
        $fecha_nacimiento,
        $fecha_expiracion,
        $fecha_salida,
        $fecha_regreso,
        $id_frontera,
        $id_transporte,
        $id_usuario,
        $codigo
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error al insertar chequeo: " . mysqli_error($conexion));
    }

    $id_chequeo = mysqli_insert_id($conexion);
    if ($id_chequeo <= 0) {
        throw new Exception("No se generó ID válido para el chequeo");
    }

    // Paso 5: Insertar trámite con el mismo código
    $query_tramite = "INSERT INTO tramite (codigo, id_chequeo) VALUES (?, ?)";
    $stmt = mysqli_prepare($conexion, $query_tramite);
    mysqli_stmt_bind_param($stmt, "si", $codigo_tramite, $id_chequeo);
    mysqli_stmt_execute($stmt);
    $id_tramite = mysqli_insert_id($conexion);

    // Paso 6: Insertar reporte inicial
    $query_reporte = "INSERT INTO reporte (id_chequeo, id_tramite) VALUES (?, ?)";
    $stmt = mysqli_prepare($conexion, $query_reporte);
    mysqli_stmt_bind_param($stmt, "ii", $id_chequeo, $id_tramite);
    mysqli_stmt_execute($stmt);

    // Paso 7: Obtener frontera para QR
    $nombre_frontera = "";
    $query_frontera = "SELECT nombre FROM frontera WHERE id_frontera = ?";
    $stmt = mysqli_prepare($conexion, $query_frontera);
    mysqli_stmt_bind_param($stmt, "i", $_POST['frontera']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $nombre_frontera = $row['nombre'];
    }

    // Confirmar transacción
    mysqli_commit($conexion);

    // Paso 8: Guardar en sesión datos para mostrar
    $_SESSION['datos_tramite'] = [
        'codigo_tramite' => $codigo_tramite,
        'nombre_completo' => $_POST['primer_nombre'] . ' ' . $_POST['primer_apellido'],
        'dui' => $_POST['dui'],
        'frontera' => $nombre_frontera,
        'fecha_salida' => $_POST['fecha_salida'],
        'placa_vehiculo' => $_POST['lleva_vehiculo'] == "1" ? $_POST['placa_vehiculo'] : null
    ];

    $_SESSION['qr_content'] = "INFOTRAMITE|" . 
        "COD:" . $codigo_tramite . "|" .
        "NOM:" . urlencode($_POST['primer_nombre']) . "|" .
        "APE:" . urlencode($_POST['primer_apellido']) . "|" .
        "DUI:" . $_POST['dui'] . "|" .
        "FRO:" . str_replace(" ", "_", $nombre_frontera) . "|" .
        "FEC:" . $_POST['fecha_salida'] . "|" .
        "PLA:" . ($_POST['lleva_vehiculo'] == "1" ? urlencode($_POST['placa_vehiculo']) : "NO");

    unset($_SESSION['datos_formulario']);

    header("Location: chequeo.php?success=Trámite registrado correctamente");
    exit();

} catch (Exception $e) {
    mysqli_rollback($conexion);
    $_SESSION['errores'] = ["Error al procesar el trámite: " . $e->getMessage()];
    $_SESSION['datos_formulario'] = $_POST;
    header("Location: chequeo.php?error=1");
    exit();
}
?>
