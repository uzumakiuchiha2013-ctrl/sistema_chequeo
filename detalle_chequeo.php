<?php
session_start();
include("conexion.php");

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_registro'])) {
    header("Location: login.php");
    exit();
}

// Obtener el ID del usuario de la sesión
$id_usuario = $_SESSION['id_registro'];

// Consulta para obtener los chequeos del usuario
$query = "SELECT 
            c.id_chequeo,
            c.primer_nombre,
            c.primer_apellido,
            c.numero_dui,
            c.fecha_nacimiento,
            c.fecha_salida,
            c.fecha_regreso,
            c.fecha_registro,
            f.nombre as nombre_frontera,
            t.codigo as codigo_tramite
          FROM chequeo c
          LEFT JOIN frontera f ON c.id_frontera = f.id_frontera
          LEFT JOIN tramite t ON c.id_chequeo = t.id_chequeo
          WHERE c.id_registro = ?
          ORDER BY c.fecha_registro DESC";

$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, "i", $id_usuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Chequeos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            
        }
        .header {
            background-color: #cceeff;
            color: black;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            
            
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .badge-status {
            font-size: 0.85rem;
        }
        .btn-print {
            background-color: #003c74;
            color: white;
        }
        .btn-print:hover {
            background-color: #5a6268;
            color: white;
        }

        .btn-primary{
           background-color: #003c74;
        }
        
        .card-header{
            background-color: #003c74;
            color: white;
        }

        .badge{
            background-color: #003c74;
        }
        
    </style>
</head>
<body>
    <div class="header text-center">
        <div class="container">
            <h1><i class="fas fa-history me-2"></i>Historial de Chequeos</h1>
            <p class="lead">Aquí puedes ver todos los chequeos que has realizado</p>
        </div>
    </div>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <a href="inicio.php" class="btn btn-primary"><i class="fas fa-arrow-left me-1"></i> Volver al Inicio</a>
            </div>
            <div class="col-md-6 text-end">
                <button onclick="window.print()" class="btn btn-print"><i class="fas fa-print me-1"></i> Imprimir</button>
            </div>
        </div>

        <div class="card">
            <div class="card-header  text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Mis Chequeos</h5>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($resultado) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>DUI</th>
                                <th>Fecha Nacimiento</th>
                                <th>Frontera</th>
                                <th>Fecha Salida</th>
                                <th>Fecha Regreso</th>
                                <th>Fecha Registro</th>
                                <th>Código Trámite</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $contador = 1;
                            while ($chequeo = mysqli_fetch_assoc($resultado)): 
                            ?>
                            <tr>
                                <td><?php echo $contador; ?></td>
                                <td><?php echo htmlspecialchars($chequeo['primer_nombre'] . ' ' . $chequeo['primer_apellido']); ?></td>
                                <td><?php echo htmlspecialchars($chequeo['numero_dui']); ?></td>
                                <td><?php echo htmlspecialchars($chequeo['fecha_nacimiento']); ?></td>
                                <td><?php echo htmlspecialchars($chequeo['nombre_frontera']); ?></td>
                                <td><?php echo htmlspecialchars($chequeo['fecha_salida']); ?></td>
                                <td><?php echo htmlspecialchars($chequeo['fecha_regreso']); ?></td>
                                <td><?php echo htmlspecialchars($chequeo['fecha_registro']); ?></td>
                                <td>
                                    <span class="badge bg-info text-dark"><?php echo htmlspecialchars($chequeo['codigo_tramite']); ?></span>
                                </td>
                                
                            </tr>
                            <?php 
                            $contador++;
                            endwhile; 
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h4>No has realizado ningún chequeo aún</h4>
                    <p>Cuando realices tu primer chequeo, aparecerá en esta lista.</p>
                    <a href="chequeo - copia.php" class="btn btn-primary mt-2">Realizar primer chequeo</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer class="bg-light text-center p-4 mt-5">
        <?php include 'footer.php'; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>