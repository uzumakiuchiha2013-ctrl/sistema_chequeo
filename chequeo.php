<?php

session_start();
require __DIR__.'/conexion.php';

if (empty($_SESSION['id_registro'])) {  // <- misma variable
  header('Location: login.php');
  exit;
}

$id = (int)$_SESSION['id_registro'];

// Traer datos del usuario para precargar/bloquear
$stmt = $conexion->prepare("
  SELECT primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, numero_dui
  FROM registro
  WHERE id_registro = ?
  LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc() ?: [];
$stmt->close();

// Inicializar variable $datos si no existe
$datos = $_SESSION['datos_formulario'] ?? [];

// Fronteras
$query_fronteras = "SELECT id_frontera, nombre FROM frontera ORDER BY nombre";
$resultado_fronteras = mysqli_query($conexion, $query_fronteras);

$fronteras = [];
if ($resultado_fronteras) {
  while ($row = mysqli_fetch_assoc($resultado_fronteras)) {
    $fronteras[] = $row;
  }
}

function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chequeo</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <!-- Flatpickr CSS (elige un tema) -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
        <!-- Librería -->
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <!-- Idioma español -->
        <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>


<style>
    html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    }

    main {
    margin-top: 80px; /* Empuja el contenido debajo del header */
    }

    main.contenido {
    flex: 1;
    }

    footer {
    background: #d6f1ff;
    padding: 1rem;
    text-align: center;
    font-size: 14px;
    color: #003c74;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: white;
        margin: 0;
        padding: 0;
        align-items: flex-start; /* Alinea arriba, no al centro de la pantalla */
        min-height: 100vh; /* Ocupa al menos el alto de la vista */
    }

    main { margin-top: 100px; }
   

    .contenido {
        max-width: 1800px;
        margin: 40px auto;
        padding: 0 40px;
        max-width: 100%;
        padding: 0 16px;
    }

    .h2_js {
        color: white;
    }

    h2 {
        text-align: center;
        color: #003c74; /* O #0a3d62, usa el que prefieras */
        margin-bottom: 10px;
        font-size: 2em;
    }

    .subtexto {
        text-align: center;
        font-size: 1.1em;
        color: black;
        margin-bottom: 30px;
    }

    hr {
        height: 3px;
        background: #003c74;
        border: none;
        width: 60%;
        margin: 20px auto;
        border-radius: 3px;
    }

    /* Alertas */
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 16px;
    }

    .alert-success {
        background-color: #dff0d8;
        border-color: #d6e9c6;
        color: #3c763d;
    }

    .alert-danger {
        background-color: #f2dede;
        border-color: #ebccd1;
        color: #a94442;
    }

    .alert i {
        margin-right: 10px;
    }

    /* Contenedor principal del formulario */
    .card-form {
        background-color: #fff;
        padding: 30px 45px;
        border-radius: 15px;
        
        max-width: 1100px; /* Ancho máximo para el formulario */
        width: 100%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); /* Sombra consistente */
        margin-top: 100px; /* Margen superior para separarlo de arriba */
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card-form h2 {
        text-align: center;
        color: #0a3d62;
        margin-bottom: 20px;
        font-weight: 700; /* Asegura que sea negrita si es necesario */
    }

    /* Contenedor de todas las filas de formulario para flex-wrap */
    .form-rows-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px; /* Espacio entre los grupos de formulario */
        justify-content: space-between;
    }

    .form-group {
        position: relative;
        flex: 1 1 300px; /* Cada grupo ocupa al menos 300px y se expande */
        margin-bottom: 10px; /* Espacio debajo de cada form-group */
    }

    /* Estilo para los <p> que actúan como etiquetas */
    .form-label-group p {
        margin-bottom: 5px; /* Espacio entre el texto y el input */
        font-size: 0.9em;
        color: #555;
        text-align: left; /* Alinea el texto a la izquierda dentro de su espacio flex */
        padding-left: 36px; /* Para alinear con el inicio del input si tiene icono */
    }

    .form-group i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #0a3d62;
        font-size: 16px;
        z-index: 2; /* Para asegurar que el icono esté sobre el input */
    }

    /* Ajuste para los iconos cuando hay un <p> arriba */
    .form-label-group i {
        top: calc(50% + 10px); /* Ajusta si el p mueve el input hacia abajo */
    }


    .form-group input,
    .form-group select {
        width: 100%;
        padding: 10px 12px 10px 36px; /* Espacio para el icono a la izquierda */
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: border 0.3s, box-shadow 0.3s;
        box-sizing: border-box; /* Crucial para que padding no agrande el ancho */
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #0a3d62;
        box-shadow: 0 0 8px rgba(10, 61, 98, 0.2);
        outline: none;
    }

    .submit-btn {
        width: 100%;
        padding: 12px;
        background-color: #0a3d62;
        color: white;
        font-size: 16px;
        font-weight: bold; /* Añadido para que sea consistente */
        border: none;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 25px; /* Más espacio sobre el botón */
        transition: background-color 0.3s ease;
        display: flex; /* Para centrar el icono y texto */
        justify-content: center;
        align-items: center;
        gap: 10px; /* Espacio entre icono y texto */
    }

    .submit-btn:hover {
        background-color: #1a5276;
    }

    /* Contenedor de campos de vehículo */
    .campos-vehiculo-container {
        display: grid; /* Se activará con JS a 'grid' */
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px; /* Espacio superior para separarlo del selector */
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 8px;
        box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.05); /* Sombra interior suave */
        /* Animación opcional al aparecer/desaparecer */
        transition: opacity 0.3s ease-in-out, max-height 0.4s ease-in-out;
        max-height: 0; /* Oculto por defecto con max-height */
        overflow: hidden; /* Para que no se vea el contenido oculto */
        opacity: 0;
    }

    .campos-vehiculo-container.visible { /* Clase que JavaScript añadirá */
        max-height: 200px; /* Suficiente para mostrar los campos, ajusta si es necesario */
        opacity: 1;
    }


    .vehiculo-field {
        /* Los estilos de form-group ya aplican, pero puedes añadir específicos si quieres */
        margin-bottom: 0; /* Asegura que no haya doble margen si el form-group lo tiene */
    }


            /* Banda informativa arriba de los datos ya cargados */
        .info-strip {
        background: #eef6ff;
        border: 1px solid #cfe2ff;
        color: #0a3d62;
        border-radius: 10px;
        padding: 12px 14px;
        margin: 10px 0 16px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        }

        /* Grupo de campos solo-lectura (precargados) */
        .form-group.readonly-group input[readonly] {
        background: #f5f7fb;     /* sombreado suave */
        border-color: #cfd6e4;
        color: #5a6472;
        cursor: not-allowed;
        box-shadow: none;
        }
        .form-group.readonly-group i {
        color: #5a86a6;          /* icono un poco más suave */
        }
        .readonly-badge {
        font-size: 12px;
        font-weight: 600;
        color: #46637a;
        background: #e6eef6;
        border: 1px solid #d6e2ea;
        padding: 2px 8px;
        border-radius: 999px;
        margin-left: auto;
        }


    /* MODAL Styles */
    #modalTramite {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.8);
        z-index: 9999;
        overflow-y: auto;
        justify-content: center;
        align-items: center;
        padding: 20px; /* Padding para evitar que el contenido toque los bordes */
    }

    #modalTramite > div {
        background: #0a3d62;
        max-width: 90%;
        width: 400px;
        margin: auto; /* Centra con auto margin si no se usa flex en el padre */
        padding: 25px;
        border-radius: 15px;
        color: white;
        text-align: center;
        box-shadow: 0 5px 25px rgba(0,0,0,0.3);
    }

    #qrCanvas {
        margin: 15px auto;
        width: 200px !important;
        height: 200px !important;
        display: block;
        background: white;
        padding: 10px;
        border-radius: 8px;
    }

    #modalTramite button {
        background: #27ae60;
        color: white;
        border: none;
        padding: 10px 20px;
        margin: 8px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 15px;
        transition: all 0.3s;
    }

    #modalTramite button:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    /* Media Queries */
    @media (max-width: 768px) {
        .card-form {
            padding: 20px 25px; /* Menos padding en móviles */
            margin-top: 20px;
        }
        .form-rows-container {
            flex-direction: column; /* Apila los campos verticalmente */
            gap: 15px;
        }
        .form-group {
            flex: 1 1 100%; /* Ocupa todo el ancho disponible */
        }
        .form-label-group p {
            padding-left: 0; /* Elimina el padding extra si no hay icono */
        }
        .form-group i {
            left: 10px; /* Ajusta la posición del icono */
        }
        .form-group input,
        .form-group select {
            padding-left: 35px; /* Ajusta padding del input para el icono */
        }
        .campos-vehiculo-container {
            grid-template-columns: 1fr; /* Una columna en móvil */
            padding: 15px;
        }
        #modalTramite > div {
            width: 95%;
            margin: 20px auto;
            padding: 15px;
        }
        #modalTramite button {
            display: block;
            width: 90%;
            margin: 8px auto;
        }
    }

            /* que el altInput se vea como tus campos */
        .flatpickr-input[readonly] {
        background: #fff; 
        cursor: pointer;
        }
        .flatpickr-input, .form-group .flatpickr-input {
        width: 100%;
        padding: 10px 12px 10px 36px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        }
        .flatpickr-calendar {
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,.15);
        }



            /* === Ajuste de ancho de la tarjeta/formulario === */
        .card-form{
        max-width: 720px;        /* <- ancho que tenías al inicio (ajústalo a gusto: 640–780px) */
        margin: 40px auto 0;     /* centrado */
        padding: 24px 28px;      /* un poco menos de padding para verse más compacto */
        }



        /* La banda informativa mantiene el mismo ancho que la tarjeta */
        .card-form .info-strip{
        margin-left: 0;
        margin-right: 0;
        }

        /* Inputs solo-lectura (precargados) – mantiene el sombreado */
        .form-group.readonly-group input[readonly]{
        background: #f5f7fb;
        border-color: #cfd6e4;
        color: #5a6472;
        }

        /* Responsive: en pantallas pequeñas que ocupe casi todo el ancho */
        @media (max-width: 768px){
        .card-form{ max-width: 95%; padding: 18px; }
        }

            /* que el input visual de flatpickr (altInput) luzca como los otros */
    .flatpickr-input[readonly] { background:#fff; cursor:pointer; }
    .form-group .flatpickr-input {
    width:100%; padding:10px 12px 10px 36px;
    border:1px solid #ccc; border-radius:8px; font-size:14px;
    }
    .flatpickr-calendar { border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.15); }


</style>
</head>
<body>

<?php require __DIR__.'/header.php'; ?>

<main class="contenido">
  <div class="card-form">
    <h2><i class="fa-solid fa-passport"></i> Formulario de Datos Personales</h2>

    <?php
    if (isset($_GET['success'])) {
      echo '<div class="alert alert-success"><i class="fas fa-check-circle"></i> '.htmlspecialchars($_GET['success']).'</div>';
    }
    if (!empty($_SESSION['errores'])) {
      echo '<div class="alert alert-danger">';
      foreach ($_SESSION['errores'] as $error) {
        echo '<p><i class="fas fa-exclamation-circle"></i> '.htmlspecialchars($error).'</p>';
      }
      echo '</div>';
      unset($_SESSION['errores']);
    }
    ?>

    <!-- IMPORTANTE: aunque enviamos estos valores readonly,
         en el PHP que procesa (procesar_chequeo.php) NO confíes en ellos;
         vuelve a leerlos por $_SESSION['id_registro'] antes de guardar. -->

   <form id="formChequeo" class="form-horizontal" action="procesar_chequeo.php" method="POST">
      <!-- 5 campos bloqueados y precargados -->

       <div class="info-strip">
        <i class="fa-solid fa-circle-info"></i>
        <div>
            Estos datos personales fueron precargados desde tu registro 
            y no pueden modificarse aquí.
            Si necesitas corregir algo, 
            actualiza tu información desde el módulo de registro.
        </div>
        <span class="readonly-badge">Solo lectura</span>
        </div>

      
      <div class="form-group readonly-group">
        <i class="fa-solid fa-user"></i>
        <input type="text" name="primer_nombre" value="<?= e($usuario['primer_nombre']) ?>" readonly>
      </div>

      <div class="form-group readonly-group">
        <i class="fa-solid fa-user"></i>
        <input type="text" name="segundo_nombre" value="<?= e($usuario['segundo_nombre']) ?>" readonly>
      </div>

      <div class="form-group readonly-group">
        <i class="fa-solid fa-user"></i>
        <input type="text" name="primer_apellido" value="<?= e($usuario['primer_apellido']) ?>" readonly>
      </div>

      <div class="form-group readonly-group">
        <i class="fa-solid fa-user"></i>
        <input type="text" name="segundo_apellido" value="<?= e($usuario['segundo_apellido']) ?>" readonly>
      </div>

      <p>DUI</p>
      <div class="form-group readonly-group">
        <i class="fa-solid fa-id-card"></i>
        <input type="text" name="dui" value="<?= e($usuario['numero_dui']) ?>" readonly>
      </div>

      <!-- El resto de tu formulario (editable por el usuario) -->
      <p>Fecha de nacimiento</p>
        <div class="form-group">
        <i class="fa-solid fa-calendar-days"></i>
        <input type="text" id="fecha_nacimiento" name="fecha_nacimiento" placeholder="Fecha de nacimiento" required>
        </div>

      <p>Fecha de expiración DUI</p>
        <div class="form-group">
        <i class="fa-solid fa-calendar-xmark"></i>
        <input type="text" id="fecha_expiracion" name="fecha_expiracion" placeholder="Fecha de vencimiento del DUI" required>
        </div>

      <p>Nacionalidad</p>
      <div class="form-group">
        <i class="fa-solid fa-flag"></i>
        <select name="nacionalidad" required>
          <option value="">Nacionalidad</option>
          <option value="Salvadoreño/a">Salvadoreño/a</option>
          <option value="Guatemalteco/a">Guatemalteco/a</option>
          <option value="Hondureño/a">Hondureño/a</option>
        </select>
      </div>

      <p>Frontera de salida</p>
      <div class="form-group">
        <i class="fa-solid fa-plane-departure"></i>
        <select name="frontera" required>
          <option value="">Frontera de salida</option>
          <?php foreach ($fronteras as $frontera): ?>
            <option value="<?= e($frontera['id_frontera']) ?>"
              <?= (isset($datos['frontera']) && $datos['frontera'] == $frontera['id_frontera']) ? 'selected' : '' ?>>
              <?= e($frontera['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Fecha de salida -->
        <p>Fecha de salida</p>
        <div class="form-group">
        <i class="fa-solid fa-calendar-day"></i>
        <input type="text" id="fecha_salida" name="fecha_salida" placeholder="Fecha de salida" required>
        </div>

        <!-- Fecha de regreso -->
        <p>Fecha de regreso</p>
        <div class="form-group">
        <i class="fa-solid fa-calendar-day"></i>
        <input type="text" id="fecha_regreso" name="fecha_regreso" placeholder="Fecha de regreso" required>
        </div>

      <p>Transporte</p>
      <div class="form-group">
        <i class="fas fa-car"></i>
        <select name="lleva_vehiculo" id="llevaVehiculo" required onchange="mostrarCamposVehiculo()">
          <option value="">-- Seleccione --</option>
          <option value="0">No llevo vehículo</option>
          <option value="1">Sí llevo vehículo</option>
        </select>
      </div>

      <div id="camposVehiculo" style="display:none; margin-top:15px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:15px;">
          <div class="form-group">
            <i class="fas fa-car-side"></i>
            <input type="text" name="placa_vehiculo" placeholder="Placa del vehículo *">
          </div>
          <div class="form-group">
            <i class="fas fa-file-alt"></i>
            <input type="text" name="tarjeta_circulacion" placeholder="Tarjeta de circulación *">
          </div>
          <div class="form-group">
            <i class="fas fa-id-badge"></i>
            <input type="text" name="licencia_conducir" placeholder="Licencia de conducir *">
          </div>
        </div>
      </div>

      <button type="submit" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i> Enviar datos
      </button>
    </form>
  </div>
</main>

<!-- Modal de confirmación -->
<div id="modalConfirmacion" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.65); z-index:9998;">
  <div style="max-width:420px; margin:90px auto; background:#ffffff; border-radius:14px; padding:22px; box-shadow:0 10px 30px rgba(0,0,0,.25); text-align:center;">
    <h3 style="margin:0 0 10px; color:#0a3d62;">¿Estás seguro de enviar los datos?</h3>
    <p style="margin:6px 0 18px; color:#333;">Verifica que toda la información sea correcta antes de continuar.</p>
    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
      <button id="btnConfirmarEnvio" style="background:#0a3d62; color:#fff; border:none; padding:10px 16px; border-radius:8px; cursor:pointer;">
        Sí, estoy seguro
      </button>
      <button id="btnCancelarEnvio" style="background:#e74c3c; color:#fff; border:none; padding:10px 16px; border-radius:8px; cursor:pointer;">
        No, voy a corroborar
      </button>
    </div>
  </div>
</div>


 <div id="modalTramite">
                <div>
                    <h3 style="margin-top: 0;">¡Trámite Registrado! ✅</h3>
                    
                    <!-- Cambiado a canvas -->
                    <canvas id="qrCanvas"></canvas>
                    
                    <p style="font-size: 18px; margin-bottom: 5px;">Tu código de trámite es:</p>
                    <div id="codigoTramite" style="font-size: 24px; font-weight: bold; margin: 10px 0 20px;"></div>
                    
                    <div style="display: flex; flex-wrap: wrap; justify-content: center;">
                        <button onclick="descargarQR()">
                            <i class="fas fa-download"></i> Descargar QR
                        </button>
                        <button onclick="copiarCodigo()">
                            <i class="fas fa-copy"></i> Copiar Código
                        </button>
                        <button onclick="cerrarModal()" style="background: #e74c3c;">
                            <i class="fas fa-times"></i> Cerrar
                        </button>
                    </div>
                </div>
            </div>


            
            <!-- Librería para generar QR -->
            <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.1/build/qrcode.min.js"></script>
            <script>
                <?php if (isset($_SESSION['datos_tramite'])): ?>
            document.addEventListener('DOMContentLoaded', function() {
                const canvas = document.getElementById("qrCanvas");
                const qrContent = decodeURIComponent(`<?= $_SESSION['qr_content'] ?>`);
                
                console.log("Contenido decodificado:", qrContent); // Verifica en consola
                
                QRCode.toCanvas(canvas, qrContent, {
                    width: 220,  // Aumentamos ligeramente el tamaño
                    margin: 3,
                    color: {
                        dark: '#0a3d62',
                        light: '#ffffff'
                    },
                    errorCorrectionLevel: 'H'  // Máxima corrección de errores
                }, function(error) {
                    if (error) {
                        console.error("Error QR:", error);
                        // Fallback: Generar código mínimo
                        QRCode.toCanvas(canvas, "COD:<?= $_SESSION['datos_tramite']['codigo_tramite'] ?>", {
                            width: 200
                        });
                    } else {
                        document.getElementById("codigoTramite").textContent = 
                            "<?= $_SESSION['datos_tramite']['codigo_tramite'] ?>";
                        document.getElementById("modalTramite").style.display = "block";
                    }
                });
            });
            <?php 
                unset($_SESSION['datos_tramite']);
                unset($_SESSION['qr_content']);
            endif; 
            ?>

            function formatearDatosQR(textoQR) {
                const datos = {};
                textoQR.split('|').forEach(item => {
                    const [clave, valor] = item.split(':');
                    datos[clave] = valor;
                });
                
                // Truco clave: Inserta un carácter invisible en el DUI
                const duiFormateado = datos.DUI.replace(/(\d{8})-(\d{1})/, '$1\u200B-$2'); // \u200B es espacio de ancho cero
                
                return `
                Código: ${datos.COD}
                Nombre: ${decodeURIComponent(datos.NOM)} ${decodeURIComponent(datos.APE)}
                DUI: ${duiFormateado} <-- ¡No es un teléfono!
                Placa: ${decodeURIComponent(datos.PLA)}
                Frontera: ${datos.FRO.replace(/_/g, ' ')}
                Fecha: ${datos.FEC}
                `;
            }
                // Función para descargar QR (versión para canvas)
            function descargarQR() {
                const canvas = document.getElementById("qrCanvas");
                const enlace = document.createElement('a');
                
                // Convertir canvas a imagen
                enlace.href = canvas.toDataURL('image/png');
                enlace.download = 'QR_Tramite_' + document.getElementById("codigoTramite").textContent + '.png';
                enlace.click();
            }

            // Función para copiar el código (actualizada)
            function copiarCodigo() {
                const codigo = document.getElementById("codigoTramite").textContent;
                navigator.clipboard.writeText(codigo).then(() => {
                    // Mostrar notificación moderna
                    const notificacion = document.createElement('div');
                    notificacion.style.position = 'fixed';
                    notificacion.style.bottom = '20px';
                    notificacion.style.left = '50%';
                    notificacion.style.transform = 'translateX(-50%)';
                    notificacion.style.backgroundColor = '#0a3d62';
                    notificacion.style.color = 'white';
                    notificacion.style.padding = '10px 20px';
                    notificacion.style.borderRadius = '5px';
                    notificacion.style.zIndex = '9999';
                    notificacion.textContent = '✓ Código copiado';
                    
                    document.body.appendChild(notificacion);
                    setTimeout(() => {
                        document.body.removeChild(notificacion);
                    }, 2000);
                }).catch(err => {
                    console.error("Error al copiar:", err);
                    alert("Error al copiar. Intente manualmente.");
                });
            }

            // Función para cerrar el modal (mejorada)
            function cerrarModal() {
                const modal = document.getElementById("modalTramite");
                modal.style.animation = 'fadeOut 0.3s ease';
                setTimeout(() => {
                    modal.style.display = "none";
                    modal.style.animation = '';
                }, 300);
            }


    
                function mostrarCamposVehiculo() {
                const llevaVehiculo = document.getElementById('llevaVehiculo').value;
                const camposVehiculo = document.getElementById('camposVehiculo');
                camposVehiculo.style.display = (llevaVehiculo === "1") ? "grid" : "none";

                const campos = camposVehiculo.querySelectorAll('input');
                campos.forEach(campo => {
                    campo.required = (llevaVehiculo === "1");
                    if (!campo.required) { campo.value = ''; }
                });
                }

                (function () {
                    const form   = document.getElementById('formChequeo');
                    const modal  = document.getElementById('modalConfirmacion');
                    const btnOK  = document.getElementById('btnConfirmarEnvio');
                    const btnNO  = document.getElementById('btnCancelarEnvio');

                    if (!form) return;

                    // Intercepta el submit y muestra el modal
                    form.addEventListener('submit', function (e) {
                    // si ya abrimos el modal, solo lo mostramos y evitamos submit
                    e.preventDefault();
                    modal.style.display = 'block';
                    });

                    // Confirmado: enviamos el formulario
                    btnOK?.addEventListener('click', function () {
                    // opcional: deshabilitar botón para evitar doble click
                    btnOK.disabled = true;
                    form.submit();
                    });

                    // Cancelado: cerramos el modal
                    btnNO?.addEventListener('click', function () {
                    modal.style.display = 'none';
                    });

                    // Cerrar modal si hace click fuera de la tarjeta
                    modal?.addEventListener('click', function (e) {
                    if (e.target === modal) modal.style.display = 'none';
                    });
                })();


                document.addEventListener('DOMContentLoaded', () => {
            const hoy = new Date();

            // Helpers de rangos
            const addYears = (d, y) => new Date(d.getFullYear()+y, d.getMonth(), d.getDate());
            const toMaxAdult = new Date(hoy.getFullYear()-18, hoy.getMonth(), hoy.getDate());        // 18+
            const toMinAdult = new Date(hoy.getFullYear()-120, hoy.getMonth(), hoy.getDate());       // hasta 120
            const duiMin     = hoy;                                                                   // no expira en el pasado
            const duiMax     = addYears(hoy, 20);                                                     // límite razonable
            const salidaMin  = hoy;                                                                   // viajar desde hoy
            const regresoMax = addYears(hoy, 2);                                                      // límite opcional 2 años

            // Fecha de nacimiento (mayores de 18)
            const fpNac = flatpickr("#fecha_nacimiento", {
                locale: flatpickr.l10ns.es,
                disableMobile: true,
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                minDate: toMinAdult,
                maxDate: toMaxAdult,
                onOpen(_, dateStr, instance){
                if (!dateStr) instance.jumpToDate(toMaxAdult);
                }
            });

            // Expiración DUI (>= hoy, <= hoy+20 años)
            const fpExp = flatpickr("#fecha_expiracion", {
                locale: flatpickr.l10ns.es,
                disableMobile: true,
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                minDate: duiMin,
                maxDate: duiMax,
                onOpen(_, dateStr, instance){
                if (!dateStr) instance.jumpToDate(duiMin);
                }
            });

            // Salida (>= hoy)
            const fpSalida = flatpickr("#fecha_salida", {
                locale: flatpickr.l10ns.es,
                disableMobile: true,
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                minDate: salidaMin,
                onOpen(_, dateStr, instance){
                if (!dateStr) instance.jumpToDate(salidaMin);
                },
                onChange(selectedDates){
                // Al elegir salida, ajusta el mínimo de regreso
                const salida = selectedDates[0] || salidaMin;
                fpRegreso.set('minDate', salida);
                // si regreso existe pero quedó antes que salida, límpialo
                const val = fpRegreso.input.value;
                if (val) {
                    const r = fpRegreso.parseDate(val, "Y-m-d");
                    if (r < salida) fpRegreso.clear();
                }
                }
            });

            // Regreso (>= salida seleccionada, máx opcional)
            const fpRegreso = flatpickr("#fecha_regreso", {
                locale: flatpickr.l10ns.es,
                disableMobile: true,
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                minDate: salidaMin,
                maxDate: regresoMax,
                onOpen(_, dateStr, instance){
                // Si hay salida, salta allí; si no, a hoy
                const salidaVal = fpSalida.selectedDates[0] || salidaMin;
                if (!dateStr) instance.jumpToDate(salidaVal);
                }
            });
            });
            </script>

<?php include 'footer.php'; ?>
</body>
</html>

