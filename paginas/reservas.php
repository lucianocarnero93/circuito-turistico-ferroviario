<?php
require_once '../configuracion/config-real.php';
require_once '../includes/functions.php';

/**
 * Página: Reservas - Ruta Rieles & Flores
 */

// Inicializar variables
$reserva_exitosa = false;
$error_reserva = null;
$csrf_token = generarTokenCSRF();

// Procesar formulario de reserva
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reservar'])) {
    $resultado = procesarReserva($_POST);
    if ($resultado['exito']) {
        $reserva_exitosa = true;
        $codigo_reserva = $resultado['codigo_reserva'];
    } else {
        $error_reserva = $resultado['error'];
    }
}

// Obtener tours disponibles
try {
    $tours_disponibles = obtenerToursDisponibles();
} catch (Exception $e) {
    error_log("Error al obtener tours: " . $e->getMessage());
    $tours_disponibles = [];
}

$page_title = "Reservas - Ruta Rieles & Flores";
$meta_description = "Reserva tu tour en bicicleta por el circuito histórico y natural de Santa Fe";
$current_page = 'reservas';

require_once '../includes/header-completo.php';
?>

<div class="container-reservas">
    <div class="hero-reservas">
        <h1>🚴‍♂️ Reserva tu Tour</h1>
        <p>Vive la experiencia completa del circuito Ruta Rieles & Flores</p>
    </div>

    <?php if ($reserva_exitosa): ?>
        <div style="background: #e8f5e8; padding: 2rem; border-radius: 12px; border-left: 4px solid #2c5530; margin-bottom: 2rem;">
            <h2 style="color: #2c5530;">✅ ¡Reserva Confirmada!</h2>
            <p>Código: <strong><?php echo $codigo_reserva; ?></strong></p>
            <p>Hemos enviado los detalles a tu email.</p>
        </div>
    <?php endif; ?>

    <?php if ($error_reserva): ?>
        <div style="background: #f8d7da; padding: 1rem; border-radius: 8px; border-left: 4px solid #dc3545; margin-bottom: 2rem;">
            <p style="color: #721c24; margin: 0;">❌ <?php echo $error_reserva; ?></p>
        </div>
    <?php endif; ?>

    <div class="formulario-reserva">
        <form method="POST" class="form-reserva">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <input type="hidden" name="reservar" value="1">
            
            <!-- Datos de Contacto -->
            <div class="seccion-formulario">
                <h3>👤 Tus Datos</h3>
                <div class="grid-formulario">
                    <div class="campo-formulario">
                        <label for="nombre_contacto">Nombre Completo *</label>
                        <input type="text" id="nombre_contacto" name="nombre_contacto" required>
                    </div>
                    <div class="campo-formulario">
                        <label for="email_contacto">Email *</label>
                        <input type="email" id="email_contacto" name="email_contacto" required>
                    </div>
                    <div class="campo-formulario">
                        <label for="telefono_contacto">Teléfono</label>
                        <input type="tel" id="telefono_contacto" name="telefono_contacto">
                    </div>
                </div>
            </div>

            <!-- Selección de Tour -->
            <div class="seccion-formulario">
                <h3>📅 Selecciona tu Tour</h3>
                <div class="campo-formulario">
                    <label for="tour_id">Fecha y Horario *</label>
                    <select id="tour_id" name="tour_id" required>
                        <option value="">Selecciona una fecha...</option>
                        <?php foreach ($tours_disponibles as $tour): ?>
                            <option value="<?php echo $tour['id']; ?>">
                                <?php echo formatearFecha($tour['fecha'], 'completo'); ?> 
                                a las <?php echo $tour['hora']; ?> 
                                - <?php echo $tour['cupos_disponibles']; ?> cupos
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Cantidad de Personas -->
            <div class="seccion-formulario">
                <h3>👥 Cantidad de Personas</h3>
                <div class="grid-formulario">
                    <div class="campo-formulario">
                        <label for="cantidad_adultos">Adultos *</label>
                        <select id="cantidad_adultos" name="cantidad_adultos" required>
                            <option value="1">1 Adulto</option>
                            <option value="2">2 Adultos</option>
                            <option value="3">3 Adultos</option>
                            <option value="4">4 Adultos</option>
                        </select>
                    </div>
                    <div class="campo-formulario">
                        <label for="cantidad_ninos">Niños (5-12 años)</label>
                        <select id="cantidad_ninos" name="cantidad_ninos">
                            <option value="0">0 Niños</option>
                            <option value="1">1 Niño</option>
                            <option value="2">2 Niños</option>
                            <option value="3">3 Niños</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Botón de Envío -->
            <div class="acciones-formulario">
                <button type="submit" class="boton boton-primario boton-grande">
                    🚴‍♂️ Confirmar Reserva
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.container-reservas {
    max-width: 800px;
    margin: 100px auto 2rem auto;
    padding: 0 20px;
}

.hero-reservas {
    text-align: center;
    margin-bottom: 3rem;
}

.hero-reservas h1 {
    color: var(--color-primario);
    margin-bottom: 1rem;
}

.formulario-reserva {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.seccion-formulario {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--color-borde);
}

.seccion-formulario:last-child {
    border-bottom: none;
}

.seccion-formulario h3 {
    color: var(--color-primario);
    margin-bottom: 1.5rem;
}

.grid-formulario {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.campo-formulario label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--color-texto);
}

.campo-formulario input,
.campo-formulario select {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid var(--color-borde);
    border-radius: 8px;
    font-size: 1rem;
}

.acciones-formulario {
    text-align: center;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .grid-formulario {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
require_once '../includes/footer.php';
?>
