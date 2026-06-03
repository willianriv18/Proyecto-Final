<?php
require 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol_id = $_POST['rol_id'];

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (rol_id, nombre, correo, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$rol_id, $nombre, $correo, $password]);
        
        echo "<script>alert('Registro exitoso. Inicia sesión.'); window.location.href='login.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Error: El correo ya está registrado.'); window.location.href='registro.php';</script>";
    }
}
?>