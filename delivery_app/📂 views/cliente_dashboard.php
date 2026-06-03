<?php
session_start();
require '../config/database.php';

// Protección de ruta: Solo clientes (rol_id = 1)
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

// Consultar restaurantes disponibles
$stmt = $pdo->query("SELECT * FROM restaurantes");
$restaurantes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">DeliveryApp - Cliente</a>
            <span class="navbar-text text-white me-3">Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Restaurantes Disponibles</h2>
        <div class="row mt-4">
            <?php foreach ($restaurantes as $rest): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($rest['nombre']); ?></h5>
                        <p class="card-text text-muted"><?php echo htmlspecialchars($rest['dirección']); ?></p>
                        <span class="badge bg-info text-dark">Horario: <?php echo htmlspecialchars($rest['horario']); ?></span>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="ver_menu.php?id=<?php echo $rest['id']; ?>" class="btn btn-primary w-100">Ver Menú</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>