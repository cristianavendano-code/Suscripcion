<?php
$host = 'localhost';
$db_name = '';
$user = '';
$password = '';

try {
    // Conexión inicial sin base de datos para verificar existencia
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crear Base de Datos si no existe
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Conectar a la base de datos
    $pdo->exec("USE `$db_name`");

    // Crear Tabla si no existe
    $sql = "CREATE TABLE IF NOT EXISTS suscripciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombreCompleto VARCHAR(100) NOT NULL,
        correo VARCHAR(100) NOT NULL UNIQUE,
        plan VARCHAR(50) NOT NULL,
        formaPago VARCHAR(50) NOT NULL,
        telefono VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        foto_perfil VARCHAR(255) DEFAULT NULL,
        password_cambiada TINYINT(1) DEFAULT 0,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);

} catch (PDOException $e) {
    die("Error crítico de conexión/configuración: " . $e->getMessage());
}
?>