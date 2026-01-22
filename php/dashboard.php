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
} catch (PDOException $e) {
    die("Error al obtener datos: " . $e->getMessage());
}


render_header('Dashboard', $path_prefix);
render_navbar($path_prefix, 'dashboard'); 
?>

<div class="container mt-4">

    <div class="welcome mb-4 shadow-sm">
        <h3 class="fw-bold">¡Bienvenido, <?php echo explode(' ', htmlspecialchars($user['nombreCompleto']))[0]; ?>!</h3>
        <p class="mb-0 opacity-75">
            <i class="bi bi-calendar3 me-2"></i> Hoy es <?php echo date('d \d\e F, Y'); ?>
        </p> 
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 h-100 shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase">Suscripción</h6>
                        <h4 class="fw-bold mb-0">Plan <?php echo ucfirst($user['plan']); ?></h4>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-stars stat-icon text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 h-100 shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase">Espacio usado</h6>
                        <h4 class="fw-bold mb-0">12.4 / 50 GB</h4>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-hdd stat-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 h-100 shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase">Estado</h6>
                        <h4 class="text-success fw-bold mb-0">Operativo</h4>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-check-circle stat-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-8">
            <div class="card p-4 border-0 shadow-sm">
                <h5 class="fw-bold mb-4"><i class="bi bi-clock-history me-2"></i> Actividad reciente</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 py-3 d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-success me-3"></i>
                        <span>Inicio de sesión correcto — Hoy <?php echo date('d/m/Y'); ?></span>
                    </li>
                    <li class="list-group-item px-0 py-3 d-flex align-items-center">
                        <i class="bi bi-shield-check text-info me-3"></i>
                        // verifica que tipo de contraseña tiene el usuario
                        <span><?php echo ($user['password_cambiada']) ? 'Contraseña personalizada activa' : 'Usando contraseña temporal'; ?></span>
                    </li>
                    <li class="list-group-item px-0 py-3 d-flex align-items-center">
                        <i class="bi bi-arrow-up-circle text-primary me-3"></i>
                        <span>Servicios de nube listos para usar</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 border-0 shadow-sm bg-white">
                <h5 class="fw-bold mb-4"><i class="bi bi-info-circle me-2"></i> Resumen de cuenta</h5>
                <div class="mb-3">
                    <label class="small text-muted d-block">Correo registrado</label>
                    <span class="fw-bold"><?php echo htmlspecialchars($user['correo']); ?></span>
                </div>
                <div class="mb-3">
                    <label class="small text-muted d-block">Método de pago</label>
                    <span class="fw-bold"><?php echo ucfirst($user['formaPago']); ?></span>
                </div>
                <div class="mb-4">
                    <label class="small text-muted d-block">Teléfono</label>
                    <span class="fw-bold"><?php echo htmlspecialchars($user['telefono']); ?></span>
                </div>

                <a href="perfil.php" class="btn btn-teal-custom w-100 rounded-pill fw-bold py-2 shadow-sm">
                    <i class="bi bi-person-gear me-2"></i> Editar mi Perfil
                </a>
            </div>
        </div>
    </div>
</div>

<?php render_footer(); ?>