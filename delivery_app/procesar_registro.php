<?php
require 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encriptación profesional
    $rol_id = $_POST['rol_id'];

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (rol_id, nombre, correo, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$rol_id, $nombre, $correo, $password]);
        
        echo "<script>alert('Registro exitoso. Por favor inicia sesión.'); window.location.href='login.php';</script>";
    } catch (PDOException $e) {
        // En caso de que el correo ya exista
        echo "<script>alert('Error: El correo ya está registrado.'); window.location.href='registro.php';</script>";
    }
}
?>