<?php
session_start();
require_once "conection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    // Iniciar sesión
    if ($accion === 'iniciarSesion') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!empty($email) && !empty($password)) {
            try {
                $query = "SELECT * FROM suscripciones WHERE correo = :input LIMIT 1";
                $stmt = $pdo->prepare($query);
                $stmt->execute([':input' => $email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['id'] = $user['id'];
                    $_SESSION['nombre_completo'] = $user['nombreCompleto'];
                    
                    // Verificar si la contraseña ha sido cambiada
                    if ($user['password_cambiada'] == 0) {
                        $_SESSION['alert'] = ['type' => 'success', 'msg' => 'Seguridad: Debes cambiar tu contraseña temporal.'];
                        header('Location: cambiarPassword.php');
                    } else {
                        $_SESSION['alert'] = ['type' => 'success', 'msg' => '¡Bienvenido de nuevo!'];
                        header('Location: dashboard.php');
                    }
                    exit;
                } else {
                    $_SESSION['alert'] = ['type' => 'error', 'msg' => 'Credenciales incorrectas.'];
                    header("Location: iniciarSesion.php");
                    exit;
                }
            } catch (PDOException $e) {
                die("Error en el servidor: " . $e->getMessage());
            }
        }
    }

    // Cambiar contraseña
    if ($accion === 'cambiarPassword') {
        $passwordActual = $_POST['passwordActual'] ?? '';
        $nuevaPassword = $_POST['nuevaPassword'] ?? '';

        if (!empty($passwordActual) && !empty($nuevaPassword)) {
            try {
                $userId = $_SESSION['id'];
                // Verificamos contraseña actual
                $stmt = $pdo->prepare("SELECT password FROM suscripciones WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $userId]);
                $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($currentUser && password_verify($passwordActual, $currentUser['password'])) {
                    // Haseamos contraseña nueva
                    $nuevaHash = password_hash($nuevaPassword, PASSWORD_BCRYPT);
                    
                    // Actualizamos Password y ponemos 1 en password_cambiada
                    $update = $pdo->prepare("UPDATE suscripciones SET password = :p, password_cambiada = 1 WHERE id = :id");
                    $update->execute([':p' => $nuevaHash, ':id' => $userId]);

                    $_SESSION['alert'] = ['type' => 'success', 'msg' => 'Contraseña actualizada correctamente.'];
                    header('Location: perfil.php'); 
                    exit;
                } else {
                    $_SESSION['alert'] = ['type' => 'error', 'msg' => 'La contraseña actual no coincide.'];
                    header("Location: cambiarPassword.php");
                    exit;
                }
            } catch (PDOException $e) {
                die("Error: " . $e->getMessage());
            }
        }
    }

    // Actualizar foto de perfil
    if ($accion === 'actualizarFoto') {
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['foto']['tmp_name'];
            $fileName = $_FILES['foto']['name'];

            // Validar extensión
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExtension, $allowedExtensions)) {
                // Le damos un nombre único
                $newFileName = "perfil_" . $_SESSION['id'] . "_" . time() . "." . $fileExtension;
                $uploadFileDir = '../assets/img/perfiles/';
                
                // Asegurar directorio
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0777, true);
                }

                // Borrar foto anterior si existe
                $stmt = $pdo->prepare("SELECT foto_perfil FROM suscripciones WHERE id = :id");
                $stmt->execute([':id' => $_SESSION['id']]);
                $oldPhoto = $stmt->fetchColumn();
                if ($oldPhoto && file_exists($uploadFileDir . $oldPhoto)) {
                    unlink($uploadFileDir . $oldPhoto);
                }

                // Mover nueva foto
                if(move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
                    $update = $pdo->prepare("UPDATE suscripciones SET foto_perfil = :foto WHERE id = :id");
                    $update->execute([':foto' => $newFileName, ':id' => $_SESSION['id']]);
                    $_SESSION['alert'] = ['type' => 'success', 'msg' => 'Foto actualizada.'];
                }
            } else {
                $_SESSION['alert'] = ['type' => 'error', 'msg' => 'Formato no válido.'];
            }
        }
        header("Location: perfil.php");
        exit;
    }

    // Eliminar foto de perfil
    if ($accion === 'eliminarFoto') {
        try {
            $userId = $_SESSION['id'];
            $dir = '../assets/img/perfiles/';

            // Obtener nombre del archivo
            $stmt = $pdo->prepare("SELECT foto_perfil FROM suscripciones WHERE id = :id");
            $stmt->execute([':id' => $userId]);
            $foto = $stmt->fetchColumn();

            // Borrar físico (unlink)
            if ($foto && file_exists($dir . $foto)) {
                unlink($dir . $foto);
            }

            // Actualizar base a null
            $update = $pdo->prepare("UPDATE suscripciones SET foto_perfil = NULL WHERE id = :id");
            $update->execute([':id' => $userId]);

            $_SESSION['alert'] = ['type' => 'success', 'msg' => 'Foto eliminada. Se usará el avatar por defecto.'];

        } catch (Exception $e) {
            $_SESSION['alert'] = ['type' => 'error', 'msg' => 'Error al eliminar imagen.'];
        }
        header("Location: perfil.php");
        exit;
    }
}
?>