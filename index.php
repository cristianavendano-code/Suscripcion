<?php
session_start();
require_once 'php/functions.php'; 

render_header('Bienvenido');
?>

<section class="hero-cloud">
    <i class="bi bi-cloud-fill cloud-bg" style="top: 10%; left: 5%; font-size: 6rem; animation-delay: 0s;"></i>
    <i class="bi bi-clouds-fill cloud-bg" style="top: 20%; right: 15%; font-size: 8rem; animation-delay: -2s;"></i>
    <i class="bi bi-cloud-fill cloud-bg" style="bottom: 15%; left: 10%; font-size: 10rem; animation-delay: -4s;"></i>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            
            <div class="col-lg-7 animate-reveal">
                <div class="badge-custom mb-3">Infraestructura de Siguiente Generación</div>
                <h1 class="display-1 fw-bold mb-0" style="letter-spacing: -2px;">
                    Cloud <span class="text-gradient">Services</span>
                </h1>
                
                <h2 class="h3 fw-light mb-4 opacity-75">
                    Tu información, siempre contigo.
                </h2>
                
                <p class="lead mb-5 pe-lg-5">
                    Gestiona tus suscripciones en la nube de manera segura, rápida y escalable.  
                    La infraestructura que Brandon y Cristian han diseñado para tu tranquilidad.
                </p>

                <div class="d-flex gap-3 flex-wrap">
                    <?php if(!isset($_SESSION['id'])): ?>
                        <a href="php/suscripcion.php" class="btn btn-cloud-main btn-lg rounded-pill px-5 fw-bold text-white shadow">
                            <i class="bi bi-rocket-takeoff me-2"></i> Suscribirse
                        </a>
                        <a href="php/iniciarSesion.php" class="btn btn-outline-light btn-lg rounded-pill px-5">
                            <i class="bi bi-shield-lock me-2"></i> Iniciar sesión
                        </a>
                    <?php else: ?>
                        <a href="php/perfil.php" class="btn btn-cloud-main btn-lg rounded-pill px-5 fw-bold text-white shadow">
                            <i class="bi bi-grid-1x2 me-2"></i> Ir a mi Panel
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block text-center animate-float">
                <i class="bi bi-cloud-arrow-up-fill cloud-icon-lg"></i>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white position-relative">
    <div class="container py-4 text-center">
        <div class="row g-4">
            <div class="col-md-4 card-feature">
                <div class="icon-box mb-3 mx-auto">
                    <i class="bi bi-shield-check fs-1 text-info"></i>
                </div>
                <h5 class="fw-bold">Seguridad Cifrada</h5>
                <p class="text-muted small">Protección de alto nivel en cada uno de tus archivos.</p>
            </div>
            <div class="col-md-4 card-feature" style="animation-delay: 0.2s;">
                <div class="icon-box mb-3 mx-auto">
                    <i class="bi bi-lightning-charge fs-1 text-info"></i>
                </div>
                <h5 class="fw-bold">Alta Velocidad</h5>
                <p class="text-muted small">Acceso instantáneo sin tiempos de espera innecesarios.</p>
            </div>
            <div class="col-md-4 card-feature" style="animation-delay: 0.4s;">
                <div class="icon-box mb-3 mx-auto">
                    <i class="bi bi-infinity fs-1 text-info"></i>
                </div>
                <h5 class="fw-bold">Escalabilidad</h5>
                <p class="text-muted small">Crecemos junto con tus necesidades de almacenamiento.</p>
            </div>
        </div>
    </div>
</section>

<?php render_footer(); ?>