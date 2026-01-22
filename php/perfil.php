<?php
session_start();
require_once 'conection.php';
require_once 'functions.php';

if (!isset($_SESSION['id'])) {
    header("Location: iniciarSesion.php");
    exit;
}

$path_prefix = '../'; 
$userId = $_SESSION['id'];

// Obtener datos del usuario
try {
    $stmt = $pdo->prepare("SELECT * FROM suscripciones WHERE id = :id");
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header("Location: iniciarSesion.php");
        exit;
    }
} catch (PDOException $e) {
    die("Error al obtener datos: " . $e->getMessage());
}

render_header('Mi Perfil', $path_prefix);
render_navbar($path_prefix, 'perfil');
?>

<section class="unit-header py-5">
    <div class="container">
        <div class="row align-items-center text-center text-md-start">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2">¡Hola,
                    <?php echo explode(' ', htmlspecialchars($user['nombreCompleto']))[0]; ?>!</h1>
                <p class="lead opacity-75 mb-0">Gestiona tu información y preferencias de cuenta.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3">
                <span class="badge rounded-pill bg-info text-dark px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-star-fill me-2"></i>Plan <?php echo ucfirst($user['plan']); ?>
                </span>
            </div>
        </div>
    </div>
</section>

<div class="container" style="margin-top: -30px; position: relative; z-index: 5;">
    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-body text-center p-5">

                    <!-- Foto de perfil -->
                    <div class="position-relative d-inline-block mb-4">
                        <?php 
                        $nombreFoto = $user['foto_perfil'] ?? null;
                        $rutaFisica = "../assets/img/perfiles/" . $nombreFoto;
                        
                        // si la foto existe, usarla; si no, usar la imagen por defecto
                        if (!empty($nombreFoto) && file_exists($rutaFisica)) {
                            $urlImagen = $path_prefix . "assets/img/perfiles/" . $nombreFoto . "?v=" . time();
                            $tieneFotoPersonalizada = true;
                        } else {
                            $urlImagen = $path_prefix . "assets/img/default-avatar.png"; 
                            $tieneFotoPersonalizada = false;
                        }
                        ?>

                        <img src="<?php echo $urlImagen; ?>"
                            class="rounded-circle shadow-sm border border-4 border-white bg-white"
                            style="width: 160px; height: 160px; object-fit: cover;" alt="Avatar">

                        <form action="actions.php" method="POST" enctype="multipart/form-data"
                            class="position-absolute bottom-0 end-0">
                            <input type="hidden" name="accion" value="actualizarFoto">
                            <label for="fotoInput" class="btn btn-primary btn-sm rounded-circle p-2 shadow"
                                style="cursor: pointer; background: #1a7a7a; border: none; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-camera-fill text-white"></i>
                            </label>
                            <input type="file" id="fotoInput" name="foto" class="d-none" onchange="this.form.submit()">
                        </form>

                        <!-- El botón de eliminar solo se muestra si hay una foto personalizada -->
                        <?php if ($tieneFotoPersonalizada): ?>
                        <button type="button"
                            class="btn btn-danger btn-sm rounded-circle p-2 shadow border-0 position-absolute bottom-0 start-0"
                            style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"
                            data-bs-toggle="modal" data-bs-target="#modalEliminar" title="Eliminar foto">
                            <i class="bi bi-trash-fill text-white"></i>
                        </button>
                        <?php endif; ?>
                    </div>

                    <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['nombreCompleto']); ?></h4>
                    <p class="text-muted small mb-4"><?php echo htmlspecialchars($user['correo']); ?></p>

                    <hr class="my-4 opacity-25">

                    <div class="d-grid gap-2">
                        <a href="cambiarPassword.php" class="btn btn-outline-dark rounded-pill fw-bold btn-sm py-2">
                            <i class="bi bi-shield-lock me-2"></i>Cambiar Contraseña
                        </a>
                        <a href="logout.php" class="btn btn-link text-danger text-decoration-none small">Cerrar sesión</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person-lines-fill text-teal me-2"></i> Datos de Suscripción
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 border rounded-4 bg-light h-100">
                                <p class="text-muted small fw-bold mb-1">TELÉFONO</p>
                                <p class="fw-bold text-dark mb-0 fs-5">
                                    <?php echo htmlspecialchars($user['telefono']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded-4 bg-light h-100">
                                <p class="text-muted small fw-bold mb-1">MÉTODO DE PAGO</p>
                                <p class="fw-bold text-dark mb-0 fs-5"><?php echo ucfirst($user['formaPago']); ?></p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 border rounded-4 bg-light">
                                <p class="text-muted small fw-bold mb-1">ID DE CLIENTE</p>
                                <p class="fw-bold text-dark mb-0 font-monospace">
                                    #<?php echo str_pad($user['id'], 6, "0", STR_PAD_LEFT); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-end">
                <a href="dashboard.php" class="btn btn-teal-custom px-5 rounded-pill fw-bold text-white shadow">
                    Ver estado de almacenamiento <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

    </div>
</div>

<!-- Modal para confirmar eliminación de foto de perfil -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"> 
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                    </div>
                </div>

                <h4 class="fw-bold mb-2">¿Eliminar foto de perfil?</h4>
                <p class="text-muted mb-4">Esta acción eliminará tu imagen actual y volverás a tener el avatar por defecto. No se puede deshacer.</p>

                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    
                    <form action="actions.php" method="POST">
                        <input type="hidden" name="accion" value="eliminarFoto">
                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-trash me-2"></i>Sí, eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5"></div> 

<?php render_footer(); ?>