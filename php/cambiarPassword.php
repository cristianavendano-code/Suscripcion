<?php
session_start();
require_once 'functions.php';

if (!isset($_SESSION['id'])) {
    header("Location: iniciarSesion.php");
    exit;
}

$path_prefix = '../';

render_header('Seguridad', $path_prefix);
?>

<section class="bg-cloud-security">
    <i class="bi bi-cloud-fill cloud-decoration" style="top: 10%; right: 10%; font-size: 8rem;"></i>
    <i class="bi bi-shield-lock cloud-decoration" style="bottom: 10%; left: 5%; font-size: 6rem; animation-delay: 1s;"></i>

    <div class="container d-flex justify-content-center">
        <div class="card card-security shadow-lg p-4 w-100">
            
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-key-fill text-teal fs-2"></i>
                </div>
                <h2 class="fw-bold" style="color: #0d3b3b;">Seguridad</h2>
                <p class="text-muted small">Actualiza tu contraseña para proteger tu cuenta</p>
            </div>

            <!-- Enviar los datos del formulario a actions.php -->
            <form action="actions.php" method="POST">
                <input type="hidden" name="accion" value="cambiarPassword">

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Contraseña actual (Temporal)</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-custom"><i class="bi bi-unlock text-muted"></i></span>
                        <input type="password" class="form-control form-control-custom py-2" name="passwordActual" minlength="5" maxlength="5" placeholder="•••••" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nueva contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-custom"><i class="bi bi-shield-plus text-muted"></i></span>
                        <input type="password" class="form-control form-control-custom py-2" name="nuevaPassword" minlength="5" maxlength="5" placeholder="•••••" required>
                    </div>
                    <div class="form-text small">Mínimo 5 caracteres.</div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-teal-custom btn-lg rounded-pill fw-bold text-white shadow-sm">
                        <i class="bi bi-arrow-repeat me-2"></i>Guardar cambios
                    </button>
                    <a href="dashboard.php" class="btn btn-link btn-sm text-decoration-none text-muted text-center">
                        Saltar por ahora
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php render_footer(); ?>