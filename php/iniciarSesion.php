<?php
session_start(); 
if (isset($_SESSION['id'])) { 
    header("Location: perfil.php"); 
    exit; 
    }

require_once 'functions.php';

$path_prefix = '../'; 

render_header('Acceso Cloud', $path_prefix);
?>

<section class="bg-cloud-security">
    <i class="bi bi-cloud-fill cloud-decoration" style="top: 15%; right: 15%; font-size: 6rem;"></i>
    <i class="bi bi-shield-lock-fill cloud-decoration" style="bottom: 15%; left: 10%; font-size: 8rem; animation-delay: 1.5s;"></i>

    <div class="card card-login p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-shield-lock-fill text-teal fs-1"></i>
            </div>
            <h2 class="fw-bold" style="color: #0d3b3b;">Bienvenido</h2>
            <p class="text-muted small">Ingresa tus credenciales para continuar</p>
        </div>

        <!-- Enviar los datos del formulario a actions.php -->
        <form action="actions.php" method="POST">
            <input type="hidden" name="accion" value="iniciarSesion">

            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text input-group-text-custom">
                        <i class="bi bi-envelope text-muted"></i>
                    </span>
                    <input type="email" class="form-control form-control-custom py-2" name="email" placeholder="ejemplo@correo.com" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-uppercase text-muted">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text input-group-text-custom">
                        <i class="bi bi-key text-muted"></i>
                    </span>
                    <input type="password" class="form-control form-control-custom py-2" name="password" minlength="5" maxlength="5" placeholder="•••••" required>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-teal-custom btn-lg rounded-pill fw-bold text-white shadow-sm">
                    Acceder <i class="bi bi-arrow-right-short"></i>
                </button>
                <a href="../index.php" class="btn btn-link btn-sm text-decoration-none text-muted mt-2 text-center">
                    <i class="bi bi-chevron-left"></i> Volver al inicio
                </a>
            </div>
        </form>
    </div>
</section>

<?php render_footer($path_prefix); ?>