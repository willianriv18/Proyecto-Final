<?php
// config/database.php

$host = 'localhost';
$dbname = 'delivery_db'; // Asegúrate de crear tu base de datos con este nombre en phpMyAdmin/MySQL
$username = 'root'; // Tu usuario de base de datos (por defecto en XAMPP/Laragon)
$password = ''; // Tu contraseña (por defecto suele estar vacía en desarrollo local)

try {
    // Configuramos el DSN (Data Source Name)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    // Opciones para manejar errores y modo de obtención de datos
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // Instanciamos la conexión
    $pdo = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    // Si falla la conexión, detenemos la ejecución y mostramos el error (solo en desarrollo)
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>