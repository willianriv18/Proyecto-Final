<?php
session_start();
require 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['rol_id'] = $usuario['rol_id'];
        $_SESSION['nombre'] = $usuario['nombre'];

        if ($usuario['rol_id'] == 1) {
            header("Location: views/cliente_dashboard.php");
        } else if ($usuario['rol_id'] == 2) {
            header("Location: views/restaurante_dashboard.php");
        }
        exit;
    } else {
        echo "<script>alert('Credenciales incorrectas'); window.location.href='login.php';</script>";
    }
}
?>