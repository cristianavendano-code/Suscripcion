<?php
// Función para renderizar el encabezado HTML
function render_header($title, $path_prefix = './') {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $title; ?> | Cloud Services</title>
        
        <!-- Enlaces a CSS y fuentes -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
        <link rel="icon" href="<?php echo $path_prefix; ?>assets/img/cloud-icon.png" type="image/x-icon">
        <link rel="stylesheet" href="<?php echo $path_prefix; ?>assets/css/main.css?v=<?php echo time(); ?>">

    </head>
    <body>
    <?php
    // LÓGICA DE INTERCEPCIÓN DE TOASTS
    if (isset($_SESSION['alert'])) {
        $type = $_SESSION['alert']['type'];
        $msg = $_SESSION['alert']['msg'];
        
        $bgClass = 'text-bg-primary';
        $icon = 'bi-info-circle-fill';
        $titulo = 'Notificación';

        if ($type === 'error' || $type === 'danger') {
            $bgClass = 'text-bg-danger';
            $icon = 'bi-exclamation-octagon-fill';
            $titulo = 'Error';
        } elseif ($type === 'success') {
            $bgClass = 'text-bg-success';
            $icon = 'bi-check-circle-fill';
            $titulo = 'Éxito';
        } elseif ($type === 'warning') {
            $bgClass = 'text-bg-warning';
            $icon = 'bi-exclamation-triangle-fill';
            $titulo = 'Atención';
        }

        // Renderizar el toast
        echo '
        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            <div id="liveToast" class="toast align-items-center '.$bgClass.' border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body fs-6">
                        <i class="bi '.$icon.' me-2"></i> <strong>'.$titulo.':</strong> '.$msg.'
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>';
       // Limpiar la alerta después de mostrarla
        unset($_SESSION['alert']); 
    }
}

// Función para renderizar la barra de navegación
function render_navbar($path_prefix = './', $current_page = '') {

    $is_logged_in = isset($_SESSION['id']);

    ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-green sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="<?php echo $path_prefix; ?>index.php">
                <i class="bi bi-cloud-check-fill me-2 fs-4 text-info"></i>
                <span>Cloud Services</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link px-3" href="dashboard.php">Inicio</a>
                    </li>
                    
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item">
                            <a class="nav-link px-3 d-flex align-items-center" href="<?php echo $path_prefix; ?>php/perfil.php">
                                <?php 
                                $foto_navbar = null;
                                // Verificar si el usuario tiene una foto de perfil
                                if(isset($_SESSION['foto_perfil']) && !empty($_SESSION['foto_perfil'])){
                                     $ruta = $path_prefix . "assets/img/perfiles/" . $_SESSION['foto_perfil'];
                                     if(file_exists($ruta)) $foto_navbar = $ruta . "?v=" . time();
                                }
                                ?>
                                <?php if ($foto_navbar): ?>
                                    <img src="<?php echo $foto_navbar; ?>" alt="Perfil" class="rounded-circle me-2 border border-2 border-white" style="width: 32px; height: 32px; object-fit: cover;">
                                <?php else: ?>
                                    <i class="bi bi-person-circle me-2 fs-5"></i> 
                                Mi Perfil
                            </a>
                        </li>
                        <?php endif; ?>

                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-danger btn-sm rounded-pill px-3" href="<?php echo $path_prefix; ?>php/logout.php">
                                <i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link px-3" href="<?php echo $path_prefix; ?>php/iniciarSesion.php">Entrar</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-teal-custom btn-sm rounded-pill px-4 shadow-sm" href="<?php echo $path_prefix; ?>php/suscripcion.php">
                                <i class="bi bi-rocket-takeoff me-1"></i> Suscribirse
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <?php
}

// Función para renderizar el pie de página HTML
function render_footer() {
    ?>
    <footer class="py-4 bg-dark text-white mt-auto border-top border-secondary">
        <div class="container text-center">
            <div class="mb-3">
                <i class="bi bi-cloud-fill fs-3 text-info"></i>
            </div>
            <p class="small mb-1 opacity-75">© 2026 Cloud Platform - Infraestructura Segura</p>
            <p class="small fw-bold" style="color: #26a6a6;">Brandon Arreola Cortés & Cristian Avendaño del Solar</p>
        </div>
    </footer>
    
    <!-- De Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script para inicializar y mostrar los toasts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toastEl = document.getElementById('liveToast');
            if (toastEl) {
                var toast = new bootstrap.Toast(toastEl, { delay: 5000 });
                toast.show();
            }
        });
    </script>
    </body>
    </html>
    <?php
}
?>