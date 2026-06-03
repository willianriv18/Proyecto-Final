<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: ../login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$stmtRest = $pdo->prepare("SELECT id, nombre FROM restaurantes WHERE usuario_id = ?");
$stmtRest->execute([$usuario_id]);
$mi_restaurante = $stmtRest->fetch();

$pedidos = [];
if ($mi_restaurante) {
    $stmtPedidos = $pdo->prepare("
        SELECT p.id, p.fecha, p.estado, u.nombre as cliente 
        FROM pedidos p 
        JOIN usuarios u ON p.cliente_id = u.id 
        WHERE p.restaurante_id = ?
        ORDER BY p.fecha DESC
    ");
    $stmtPedidos->execute([$mi_restaurante['id']]);
    $pedidos = $stmtPedidos->fetchAll();
}

$es_vista = true; // Variable para que header.php conecte bien CSS/JS
include '../includes/header.php';
?>

<nav class="navbar navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand" href="#">Panel de Administración</a>
        <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
    </div>
</nav>

<div class="container mt-5">
    <?php if (!$mi_restaurante): ?>
        <div class="alert alert-warning">
            <h4>Falta configurar tu local</h4>
            <p>Debes ingresar los datos de tu restaurante en la base de datos para comenzar a recibir pedidos.</p>
        </div>
    <?php else: ?>
        <h2>Gestión de Pedidos - <?php echo htmlspecialchars($mi_restaurante['nombre']); ?></h2>
        <table class="table table-striped table-hover mt-4 bg-white shadow-sm rounded">
            <thead class="table-dark">
                <tr>
                    <th># Pedido</th>
                    <th>Cliente</th>
                    <th>Fecha y Hora</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($pedidos) > 0): ?>
                    <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td><?php echo $pedido['id']; ?></td>
                        <td><?php echo htmlspecialchars($pedido['cliente']); ?></td>
                        <td><?php echo $pedido['fecha']; ?></td>
                        <td><span class="badge bg-warning"><?php echo $pedido['estado']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">No hay pedidos recientes.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>