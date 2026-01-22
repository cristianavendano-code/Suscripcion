<?php
session_start(); 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Cargamos las librerías del correo
require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require_once '../php/conection.php';

// Mis variables recibidas del formulario
$nombre   = $_POST['nombre']   ?? '';
$correo   = $_POST['correo']   ?? '';
$plan     = $_POST['plan']     ?? '';
$pago     = $_POST['pago']     ?? '';
$telefono = $_POST['telefono'] ?? ''; 

if (empty($nombre) || empty($correo) || empty($plan) || empty($pago) || empty($telefono)) {
    $_SESSION['alert'] = [
        'type' => 'danger',
        'msg'  => 'Por favor, complete todos los campos.'
    ];
    header("Location: ../index.php");
    exit;
}

// Generar contraseña
$caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
$passwordPlana = substr(str_shuffle($caracteres), 0, 5);
// Hashear la contraseña
$passwordHash = password_hash($passwordPlana, PASSWORD_BCRYPT); 

try {
    // Guardar en Base de Datos
    $sql = "INSERT INTO suscripciones (nombreCompleto, correo, plan, formaPago, telefono, password) 
            VALUES (:nombre, :correo, :plan, :formaPago, :telefono, :password)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre'    => $nombre,
        ':correo'    => $correo,
        ':plan'      => $plan,
        ':formaPago' => $pago,
        ':telefono'  => $telefono,
        ':password'  => $passwordHash
    ]);

    // Enviar correo con PHPMailer
    $mail = new PHPMailer(true);
    
    // Configuración del servidor SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = '';
    $mail->Password   = '';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // sirve para puerto 587
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('correo@gmail.com', 'Suscripción Cloud Services');
    $mail->addAddress($correo);

    $mail->Subject = 'Bienvenido a Cloud Services - Datos de Acceso';
    $mail->Body = "Hola $nombre, gracias por unirte a Cloud Services.\n\n" .
                  "Tu suscripción se ha realizado con éxito:\n" .
                  "------------------------------------------\n" .
                  "Plan: " . strtoupper($plan) . "\n" .
                  "Teléfono: $telefono\n" .
                  "Contraseña Temporal: $passwordPlana\n" .
                  "------------------------------------------\n\n" .
                  "Por seguridad, te recomendamos cambiar tu contraseña en tu perfil después de iniciar sesión.\n\n" .
                  "Atentamente,\n" .
                  "El equipo de Cloud Services";

    $mail->send();

    $_SESSION['alert'] = [
        'type' => 'success',
        'msg'  => '¡Suscripción exitosa! Revisa tu correo para obtener tu contraseña.'
    ];

} catch (\PDOException $e) {
    // si hay datos duplicados
    if ($e->getCode() == '23000') {
        $_SESSION['alert'] = [
            'type' => 'warning',
            'msg'  => '¡Ups! Este correo ya está registrado. Intenta iniciar sesión.'
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'danger',
            'msg'  => 'Error de base de datos: ' . $e->getMessage()
        ];
    }

} catch (Exception $e) {
    
    $_SESSION['alert'] = [
        'type' => 'warning',
        'msg'  => 'Usuario registrado, pero no se pudo enviar el correo. Contraseña temporal: ' . $passwordPlana
    ];
}

header("Location: ../index.php");
exit;
?>