<?php
/**
 * Página: Reservas - Ruta Rieles & Flores
 * Sistema completo de reservas para el circuito
 */

// Procesar formulario de reserva
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reservar'])) {
    $resultado = procesarReserva($_POST);
    if ($resultado['exito']) {
        header('Location: ' . URL_SITIO . '/reservas?exito=' . $resultado['codigo_reserva']);
        exit;
    } else {
        $error_reserva = $resultado['error'];
    }
}

// Obtener tours disponibles
try {
    $consulta_tours = "
        SELECT t.*, 
               (t.cupos_totales - COUNT(r.id)) as cupos_reales
        FROM tours t
        LEFT JOIN reservas r ON t.id = r.tour_id AND r.estado = 'confirmada'
        WHERE t.fecha >= CURDATE() 
          AND t.estado = 'disponible'
        GROUP BY t.id
        HAVING cupos_reales > 0
        ORDER BY t.fecha ASC, t.hora ASC
    ";
    $tours_disponibles = $conexion->query($consulta_tours)->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error al cargar tours: " . $e->getMessage());
    $tours_disponibles = [];
}

// Mensaje de éxito
$reserva_exitosa = isset($_GET['exito']);
$codigo_reserva = $_GET['exito'] ?? '';
?>

<!-- Hero Section de Reservas -->
<section class="hero-reservas">
    <div class="fondo-hero">
        <div class="overlay-hero"></div>
    </div>
    <div class="contenido-hero">
        <h1 class="titulo-hero">Reservá Tu Experiencia</h1>
        <p class="descripcion-hero">
            Viví una aventura única en familia. Recorré Santa Fe en bicicleta descubriendo 
            historia, naturaleza y los mejores sabores locales.
        </p>
    </div>
</section>

<!-- Confirmación de Reserva Exitosa -->
<?php if ($reserva_exitosa): ?>
<section class="seccion-confirmacion">
    <div class="contenedor">
        <div class="tarjeta-confirmacion">
            <div class="icono-exito">✅</div>
            <h2>¡Reserva Confirmada!</h2>
            <p class="codigo-reserva">Código de reserva: <strong><?php echo $codigo_reserva; ?></strong></p>
            <p>Te enviamos un email con todos los detalles de tu reserva. Recordá llegar 15 minutos antes al punto de encuentro.</p>
            <div class="acciones-confirmacion">
                <a href="<?php echo URL_SITIO; ?>/index" class="boton boton-primario">Volver al Inicio</a>
                <button onclick="window.print()" class="boton boton-secundario">
                    <i class="fas fa-print"></i> Imprimir Confirmación
                </button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Proceso de Reserva -->
<section class="seccion-proceso-reserva <?php echo $reserva_exitosa ? 'oculto' : ''; ?>">
    <div class="contenedor">
        <!-- Pasos del Proceso -->
        <div class="pasos-reserva">
            <div class="paso activo" data-paso="1">
                <span class="numero-paso">1</span>
                <span class="texto-paso">Seleccionar Fecha</span>
            </div>
            <div class="paso" data-paso="2">
                <span class="numero-paso">2</span>
                <span class="texto-paso">Datos Personales</span>
            </div>
            <div class="paso" data-paso="3">
                <span class="numero-paso">3</span>
                <span class="texto-paso">Confirmación</span>
            </div>
        </div>

        <!-- Formulario de Reserva -->
        <form id="formulario-reserva" method="POST" class="formulario-reserva">
            <input type="hidden" name="csrf_token" value="<?php echo generarTokenCSRF(); ?>">
            <input type="hidden" name="reservar" value="1">
            
            <!-- Paso 1: Selección de Tour -->
            <div class="paso-contenido activo" data-paso="1">
                <div class="cabecera-paso">
                    <h2>Seleccioná Tu Fecha</h2>
                    <p>Elegí el día y horario que mejor se adapte a tus planes</p>
                </div>
                
                <?php if (!empty($tours_disponibles)): ?>
                    <div class="grid-tours">
                        <?php foreach ($tours_disponibles as $tour): ?>
                        <div class="tarjeta-tour">
                            <input type="radio" name="tour_id" value="<?php echo $tour['id']; ?>" 
                                   id="tour-<?php echo $tour['id']; ?>" class="input-tour" required>
                            <label for="tour-<?php echo $tour['id']; ?>" class="contenido-tour">
                                <div class="fecha-tour">
                                    <span class="dia"><?php echo formatearFecha($tour['fecha'], 'corto'); ?></span>
                                    <span class="hora"><?php echo substr($tour['hora'], 0, 5); ?> hs</span>
                                </div>
                                <div class="info-tour">
                                    <div class="cupos-disponibles">
                                        <i class="fas fa-users"></i>
                                        <?php echo $tour['cupos_reales']; ?> cupos disponibles
                                    </div>
                                    <div class="guia-tour">
                                        <i class="fas fa-user"></i>
                                        Guía: <?php echo htmlspecialchars($tour['guia_asignado']); ?>
                                    </div>
                                </div>
                                <div class="precio-tour">
                                    <span class="desde">Desde</span>
                                    <span class="monto">$2.500</span>
                                </div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="estado-vacio-tours">
                        <div class="icono-estado">📅</div>
                        <h3>No hay tours disponibles</h3>
                        <p>No hay fechas disponibles en este momento. Por favor, intentá más tarde.</p>
                    </div>
                <?php endif; ?>
                
                <div class="acciones-paso">
                    <button type="button" class="boton boton-primario btn-siguiente" data-siguiente="2" disabled>
                        Siguiente <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Paso 2: Datos Personales -->
            <div class="paso-contenido" data-paso="2">
                <div class="cabecera-paso">
                    <h2>Tus Datos</h2>
                    <p>Completá la información para confirmar tu reserva</p>
                </div>
                
                <div class="grid-formulario">
                    <div class="grupo-formulario">
                        <label for="nombre">Nombre Completo *</label>
                        <input type="text" id="nombre" name="nombre" required 
                               placeholder="Ej: María González">
                    </div>
                    
                    <div class="grupo-formulario">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required 
                               placeholder="ejemplo@email.com">
                    </div>
                    
                    <div class="grupo-formulario">
                        <label for="telefono">Teléfono *</label>
                        <input type="tel" id="telefono" name="telefono" required 
                               placeholder="+54 342 123-4567">
                    </div>
                    
                    <div class="grupo-formulario">
                        <label for="cantidad_adultos">Adultos *</label>
                        <select id="cantidad_adultos" name="cantidad_adultos" required>
                            <option value="">Seleccionar</option>
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?> adulto<?php echo $i > 1 ? 's' : ''; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="grupo-formulario">
                        <label for="cantidad_ninos">Niños (6-12 años)</label>
                        <select id="cantidad_ninos" name="cantidad_ninos">
                            <option value="0">0 niños</option>
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?> niño<?php echo $i > 1 ? 's' : ''; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="grupo-formulario ancho-completo">
                        <label for="comentarios">Comentarios o Requerimientos Especiales</label>
                        <textarea id="comentarios" name="comentarios" 
                                  placeholder="Alergias alimentarias, necesidades especiales, etc." 
                                  rows="4"></textarea>
                    </div>
                </div>
                
                <!-- Resumen de Precios -->
                <div class="resumen-precios">
                    <h3>Resumen de Precios</h3>
                    <div class="detalle-precios">
                        <div class="item-precio">
                            <span>Adultos (<span id="contador-adultos">0</span>)</span>
                            <span id="total-adultos">$0</span>
                        </div>
                        <div class="item-precio">
                            <span>Niños (<span id="contador-ninos">0</span>)</span>
                            <span id="total-ninos">$0</span>
                        </div>
                        <div class="item-precio total">
                            <span><strong>Total</strong></span>
                            <span id="total-general"><strong>$0</strong></span>
                        </div>
                    </div>
                </div>
                
                <div class="acciones-paso">
                    <button type="button" class="boton boton-contorno btn-anterior" data-anterior="1">
                        <i class="fas fa-arrow-left"></i> Anterior
                    </button>
                    <button type="button" class="boton boton-primario btn-siguiente" data-siguiente="3">
                        Siguiente <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Paso 3: Confirmación -->
            <div class="paso-contenido" data-paso="3">
                <div class="cabecera-paso">
                    <h2>Confirmá Tu Reserva</h2>
                    <p>Revisá los detalles antes de confirmar</p>
                </div>
                
                <div class="resumen-reserva">
                    <div class="seccion-resumen">
                        <h3>Detalles del Tour</h3>
                        <div id="resumen-tour" class="detalle-resumen">
                            <!-- Se llena con JavaScript -->
                        </div>
                    </div>
                    
                    <div class="seccion-resumen">
                        <h3>Información Personal</h3>
                        <div id="resumen-datos" class="detalle-resumen">
                            <!-- Se llena con JavaScript -->
                        </div>
                    </div>
                    
                    <div class="seccion-resumen">
                        <h3>Detalles de Pago</h3>
                        <div id="resumen-pago" class="detalle-resumen">
                            <!-- Se llena con JavaScript -->
                        </div>
                    </div>
                </div>
                
                <!-- Términos y Condiciones -->
                <div class="terminos-condiciones">
                    <label class="checkbox-terminos">
                        <input type="checkbox" name="acepto_terminos" required>
                        <span class="checkmark"></span>
                        Acepto los <a href="/terminos" target="_blank">términos y condiciones</a> y 
                        <a href="/privacidad" target="_blank">política de privacidad</a>
                    </label>
                    
                    <label class="checkbox-terminos">
                        <input type="checkbox" name="acepto_cancelacion" required>
                        <span class="checkmark"></span>
                        Entiendo que puedo cancelar sin cargo hasta 24 horas antes del tour
                    </label>
                </div>
                
                <?php if (isset($error_reserva)): ?>
                <div class="error-reserva">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error_reserva); ?>
                </div>
                <?php endif; ?>
                
                <div class="acciones-paso">
                    <button type="button" class="boton boton-contorno btn-anterior" data-anterior="2">
                        <i class="fas fa-arrow-left"></i> Anterior
                    </button>
                    <button type="submit" class="boton boton-primario btn-confirmar">
                        <i class="fas fa-check"></i> Confirmar Reserva
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Información Importante -->
<section class="seccion-informacion-reserva">
    <div class="contenedor">
        <div class="grid-informacion">
            <div class="tarjeta-informacion">
                <div class="icono-informacion">📍</div>
                <h3>Punto de Encuentro</h3>
                <p>Estación Belgrano - Av. Belgrano 1250, Santa Fe</p>
                <p><strong>Llegar 15 minutos antes</strong></p>
            </div>
            
            <div class="tarjeta-informacion">
                <div class="icono-informacion">⏱️</div>
                <h3>Duración</h3>
                <p>3 horas aproximadamente</p>
                <p>Incluye paradas y descansos</p>
            </div>
            
            <div class="tarjeta-informacion">
                <div class="icono-informacion">💰</div>
                <h3>Política de Cancelación</h3>
                <p>Cancelación gratuita hasta 24 horas antes</p>
                <p>Reembolso del 50% con menos de 24 horas</p>
            </div>
            
            <div class="tarjeta-informacion">
                <div class="icono-informacion">🌧️</div>
                <h3>En Caso de Mal Tiempo</h3>
                <p>Tour se pospone o reembolso completo</p>
                <p>Te contactaremos para reprogramar</p>
            </div>
        </div>
    </div>
</section>

<script>
// Precios
const PRECIOS = {
    adulto: 2500,
    nino: 1500,
    familia: 6000
};

// Sistema de reservas
class SistemaReservas {
    constructor() {
        this.tourSeleccionado = null;
        this.datosUsuario = {};
        this.init();
    }

    init() {
        this.configurarEventos();
        this.actualizarResumenPrecios();
    }

    configurarEventos() {
        // Selección de tour
        document.querySelectorAll('.input-tour').forEach(input => {
            input.addEventListener('change', (e) => {
                this.tourSeleccionado = e.target.value;
                document.querySelector('.btn-siguiente[data-siguiente="2"]').disabled = !this.tourSeleccionado;
            });
        });

        // Cambios en cantidades
        document.getElementById('cantidad_adultos').addEventListener('change', () => {
            this.actualizarResumenPrecios();
        });

        document.getElementById('cantidad_ninos').addEventListener('change', () => {
            this.actualizarResumenPrecios();
        });

        // Navegación entre pasos
        document.querySelectorAll('.btn-siguiente').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const pasoSiguiente = e.target.dataset.siguiente;
                if (this.validarPaso(parseInt(pasoSiguiente) - 1)) {
                    this.cambiarPaso(pasoSiguiente);
                }
            });
        });

        document.querySelectorAll('.btn-anterior').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const pasoAnterior = e.target.dataset.anterior;
                this.cambiarPaso(pasoAnterior);
            });
        });

        // Actualizar resumen en tiempo real
        document.querySelectorAll('#formulario-reserva input, #formulario-reserva select').forEach(input => {
            input.addEventListener('input', () => {
                this.actualizarResumenConfirmacion();
            });
        });
    }

    validarPaso(paso) {
        switch(paso) {
            case 1:
                return this.tourSeleccionado !== null;
            case 2:
                const form = document.getElementById('formulario-reserva');
                return form.checkValidity();
            default:
                return true;
        }
    }

    cambiarPaso(paso) {
        // Ocultar todos los pasos
        document.querySelectorAll('.paso-contenido').forEach(contenido => {
            contenido.classList.remove('activo');
        });

        // Mostrar paso actual
        document.querySelector(`.paso-contenido[data-paso="${paso}"]`).classList.add('activo');

        // Actualizar indicadores de pasos
        document.querySelectorAll('.paso').forEach(pasoElem => {
            pasoElem.classList.remove('activo');
            if (parseInt(pasoElem.dataset.paso) <= parseInt(paso)) {
                pasoElem.classList.add('activo');
            }
        });

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Actualizar resumen en paso 3
        if (paso === '3') {
            this.actualizarResumenConfirmacion();
        }
    }

    actualizarResumenPrecios() {
        const adultos = parseInt(document.getElementById('cantidad_adultos').value) || 0;
        const ninos = parseInt(document.getElementById('cantidad_ninos').value) || 0;
        
        const totalAdultos = adultos * PRECIOS.adulto;
        const totalNinos = ninos * PRECIOS.nino;
        const totalGeneral = totalAdultos + totalNinos;

        // Aplicar descuento familiar
        let descuentoAplicado = false;
        let totalConDescuento = totalGeneral;
        
        if (adultos >= 2 && ninos >= 2) {
            const precioFamilia = Math.min(PRECIOS.familia, totalGeneral);
            totalConDescuento = precioFamilia;
            descuentoAplicado = true;
        }

        // Actualizar UI
        document.getElementById('contador-adultos').textContent = adultos;
        document.getElementById('contador-ninos').textContent = ninos;
        document.getElementById('total-adultos').textContent = `$${totalAdultos.toLocaleString()}`;
        document.getElementById('total-ninos').textContent = `$${totalNinos.toLocaleString()}`;
        document.getElementById('total-general').innerHTML = 
            `<strong>$${totalConDescuento.toLocaleString()}</strong>`;

        if (descuentoAplicado) {
            document.getElementById('total-general').innerHTML += 
                ' <span class="descuento-familiar">(Pack Familiar Aplicado)</span>';
        }
    }

    actualizarResumenConfirmacion() {
        // Resumen del tour
        const tourSeleccionado = document.querySelector('.input-tour:checked');
        if (tourSeleccionado) {
            const label = tourSeleccionado.nextElementSibling;
            const fecha = label.querySelector('.dia').textContent;
            const hora = label.querySelector('.hora').textContent;
            document.getElementById('resumen-tour').innerHTML = `
                <p><strong>Fecha:</strong> ${fecha}</p>
                <p><strong>Hora:</strong> ${hora}</p>
                <p><strong>Punto de encuentro:</strong> Estación Belgrano</p>
            `;
        }

        // Resumen de datos personales
        const nombre = document.getElementById('nombre').value;
        const email = document.getElementById('email').value;
        const telefono = document.getElementById('telefono').value;
        const adultos = document.getElementById('cantidad_adultos').value;
        const ninos = document.getElementById('cantidad_ninos').value;
        const comentarios = document.getElementById('comentarios').value;

        document.getElementById('resumen-datos').innerHTML = `
            <p><strong>Nombre:</strong> ${nombre || 'No completado'}</p>
            <p><strong>Email:</strong> ${email || 'No completado'}</p>
            <p><strong>Teléfono:</strong> ${telefono || 'No completado'}</p>
            <p><strong>Participantes:</strong> ${adultos || 0} adultos, ${ninos || 0} niños</p>
            ${comentarios ? `<p><strong>Comentarios:</strong> ${comentarios}</p>` : ''}
        `;

        // Resumen de pago
        this.actualizarResumenPrecios();
        const total = document.getElementById('total-general').textContent;
        document.getElementById('resumen-pago').innerHTML = `
            <p><strong>Total a pagar:</strong> ${total}</p>
            <p><strong>Método de pago:</strong> Efectivo en el punto de encuentro</p>
            <p><small>El pago se realiza el día del tour antes de comenzar</small></p>
        `;
    }
}

// Inicializar sistema de reservas
document.addEventListener('DOMContentLoaded', function() {
    new SistemaReservas();
});
</script>
