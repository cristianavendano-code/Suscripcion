<?php
session_start();
require_once 'functions.php';
$path_prefix = '../';

render_header('Nueva Suscripción', $path_prefix);
?>

<!-- Esto es para los estilos y scripts del input de teléfono -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

<section class="bg-cloud-security">
    <i class="bi bi-cloud-fill cloud-decoration" style="top: 10%; right: 10%; font-size: 8rem;"></i>
    <i class="bi bi-rocket-takeoff-fill cloud-decoration" style="bottom: 10%; left: 5%; font-size: 6rem; animation-delay: 1s;"></i>

    <div class="card card-security p-4 p-md-5">
        
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3 shadow-sm" style="width: 70px; height: 70px;">
                <i class="bi bi-rocket-takeoff text-teal fs-2"></i>
            </div>
            <h2 class="fw-bold" style="color: #0d3b3b;">Suscripción</h2>
            <p class="text-muted small">Únete a la infraestructura segura de Cloud Services</p>
        </div>

        <!-- Enviar los datos del formulario a enviar.php -->
        <form action="enviar.php" method="POST" id="subscriptionForm">
            
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Nombre completo</label>
                <div class="input-group">
                    <span class="input-group-text input-group-text-custom"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" class="form-control form-control-custom py-2" name="nombre" placeholder="Ej. Juan Perez" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Correo electrónico</label>
                <div class="input-group">
                    <span class="input-group-text input-group-text-custom"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" class="form-control form-control-custom py-2" name="correo" placeholder="hola@ejemplo.com" required>
                </div>
            </div>

            <div class="mb-4 pt-2">
                <label class="form-label fw-bold small text-uppercase text-muted mb-2">Selecciona un plan</label>
                <div class="option-group p-3">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" id="basico" name="plan" value="basico" required>
                        <label class="form-check-label w-100" for="basico">
                            Básico - 50GB <span class="float-end fw-bold text-teal">$89</span>
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" id="estandar" name="plan" value="estandar">
                        <label class="form-check-label w-100" for="estandar">
                            Estándar - 150GB <span class="float-end fw-bold text-teal">$149</span>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" id="premium" name="plan" value="premium">
                        <label class="form-check-label w-100" for="premium">
                            Premium - 500GB <span class="float-end fw-bold text-teal">$999</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-uppercase text-muted mb-2">Método de pago</label>
                <div class="option-group p-3">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" id="debito" name="pago" value="debito" required>
                        <label class="form-check-label" for="debito">Tarjeta de Débito / Crédito</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" id="regalo" name="pago" value="regalo">
                        <label class="form-check-label" for="regalo">Tarjeta de Regalo</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" id="efectivo" name="pago" value="efectivo">
                        <label class="form-check-label" for="efectivo">Efectivo en puntos de pago</label>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-uppercase text-muted">Teléfono Móvil</label>
                <input type="tel" id="phone" class="form-control bg-light border-0" name="telefono_full" style="width: 100% !important; border-radius: 8px;" required>
                <input type="hidden" name="telefono" id="hidden_phone">
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-teal-custom btn-lg rounded-pill fw-bold text-white shadow-sm">
                    Completar Suscripción <i class="bi bi-arrow-right-short"></i>
                </button>
                <a href="../index.php" class="btn btn-link btn-sm text-decoration-none text-muted text-center">
                    Cancelar y volver
                </a>
            </div>
        </form>
    </div>
</section>

<script>
    // Script para el input de teléfono
    const phoneInput = document.querySelector("#phone");
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "mx", 
        preferredCountries: ["mx", "us", "es"],
        separateDialCode: true,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    });

    // Validar el formulario antes de enviarlo
    const form = document.querySelector("#subscriptionForm");
    form.addEventListener("submit", function(e) {
        // Obtener el número de teléfono sin formato
        const rawNumber = phoneInput.value.replace(/\D/g, ''); 
        if (rawNumber.length !== 10) {
            e.preventDefault();
            alert("El número de teléfono debe tener exactamente 10 dígitos.");
            return false;
        }
        document.querySelector("#hidden_phone").value = rawNumber;
    });

    // Limitar la entrada a solo números y máximo 10 dígitos
    phoneInput.addEventListener("input", function() {
        this.value = this.value.replace(/\D/g, '').substring(0, 10);
    });
</script>

<?php render_footer($path_prefix); ?>