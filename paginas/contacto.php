<?php
require_once '../configuracion/config-real.php';

$page_title = "Contacto - Ruta Rieles & Flores";
$meta_description = "Contáctanos para más información";
$current_page = 'contacto';

require_once '../includes/header-completo.php';
?>
<?php
require_once '../configuracion/config-real.php';

$page_title = "Contacto - Ruta Rieles & Flores";
$meta_description = "Contáctanos para más información";
$current_page = 'contacto';

require_once '../includes/header-completo.php';
?>
<?php
/**
 * Página: Contacto - Ruta Rieles & Flores
 * Formulario de contacto y información
 */

// Procesar formulario de contacto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contactar'])) {
    $resultado = procesarContacto($_POST);
    if ($resultado['exito']) {
        $mensaje_exito = "¡Mensaje enviado correctamente! Te responderemos a la brevedad.";
    } else {
        $error_contacto = $resultado['error'];
    }
}
?>

<!-- Hero Section de Contacto -->
<section class="hero-contacto">
    <div class="fondo-hero">
        <div class="overlay-hero"></div>
    </div>
    <div class="contenido-hero">
        <h1 class="titulo-hero">Contactanos</h1>
        <p class="descripcion-hero">
            ¿Tenés dudas sobre el circuito? ¿Necesitás información adicional? 
            Estamos aquí para ayudarte.
        </p>
    </div>
</section>

<!-- Información de Contacto -->
<section class="seccion-informacion-contacto">
    <div class="contenedor">
        <div class="grid-informacion-contacto">
            <div class="tarjeta-info-contacto">
                <div class="icono-info">📍</div>
                <h3>Visitános</h3>
                <p>Estación Belgrano</p>
                <p>Av. Belgrano 1250, Santa Fe</p>
                <p>Argentina</p>
            </div>
            
            <div class="tarjeta-info-contacto">
                <div class="icono-info">📞</div>
                <h3>Llamanos</h3>
                <p>+54 342 123-4567</p>
                <p>Lunes a Domingo</p>
                <p>8:00 - 20:00 hs</p>
            </div>
            
            <div class="tarjeta-info-contacto">
                <div class="icono-info">✉️</div>
                <h3>Escribinos</h3>
                <p>info@ruta-rieles-flores.com</p>
                <p>reservas@ruta-rieles-flores.com</p>
                <p>Respondemos en 24h</p>
            </div>
            
            <div class="tarjeta-info-contacto">
                <div class="icono-info">🕒</div>
                <h3>Horarios de Tours</h3>
                <p>Mañana: 9:00 hs</p>
                <p>Tarde: 14:00 hs</p>
                <p>Tarde: 16:30 hs</p>
            </div>
        </div>
    </div>
</section>

<!-- Formulario de Contacto -->
<section class="seccion-formulario-contacto">
    <div class="contenedor">
        <div class="grid-formulario-contacto">
            <div class="info-formulario">
                <h2>Envianos tu mensaje</h2>
                <p>
                    ¿Tenés alguna pregunta específica sobre el circuito? ¿Necesitás información 
                    sobre accesibilidad, requerimientos especiales o grupos grandes? Completá el 
                    formulario y te responderemos a la brevedad.
                </p>
                
                <div class="ventajas-contacto">
                    <div class="ventaja">
                        <span class="icono-ventaja">⚡</span>
                        <span>Respuesta en menos de 24 horas</span>
                    </div>
                    <div class="ventaja">
                        <span class="icono-ventaja">👥</span>
                        <span>Atención personalizada</span>
                    </div>
                    <div class="ventaja">
                        <span class="icono-ventaja">💬</span>
                        <span>Asesoramiento sin compromiso</span>
                    </div>
                </div>
            </div>
            
            <div class="formulario-contacto">
                <?php if (isset($mensaje_exito)): ?>
                <div class="mensaje-exito">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($mensaje_exito); ?>
                </div>
                <?php endif; ?>
                
                <?php if (isset($error_contacto)): ?>
                <div class="mensaje-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error_contacto); ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="formulario-contacto">
                    <input type="hidden" name="csrf_token" value="<?php echo generarTokenCSRF(); ?>">
                    <input type="hidden" name="contactar" value="1">
                    
                    <div class="grupo-formulario">
                        <label for="nombre_contacto">Nombre Completo *</label>
                        <input type="text" id="nombre_contacto" name="nombre_contacto" required 
                               placeholder="Tu nombre completo">
                    </div>
                    
                    <div class="grupo-formulario">
                        <label for="email_contacto">Email *</label>
                        <input type="email" id="email_contacto" name="email_contacto" required 
                               placeholder="tu@email.com">
                    </div>
                    
                    <div class="grupo-formulario">
                        <label for="telefono_contacto">Teléfono</label>
                        <input type="tel" id="telefono_contacto" name="telefono_contacto" 
                               placeholder="+54 342 123-4567">
                    </div>
                    
                    <div class="grupo-formulario">
                        <label for="asunto">Asunto *</label>
                        <select id="asunto" name="asunto" required>
                            <option value="">Seleccionar asunto</option>
                            <option value="informacion">Información general</option>
                            <option value="reservas">Consultas sobre reservas</option>
                            <option value="grupos">Grupos y empresas</option>
                            <option value="accesibilidad">Accesibilidad</option>
                            <option value="prensa">Prensa y medios</option>
                            <option value="otros">Otros</option>
                        </select>
                    </div>
                    
                    <div class="grupo-formulario">
                        <label for="mensaje">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" required 
                                  placeholder="Contanos en qué podemos ayudarte..." 
                                  rows="6"></textarea>
                    </div>
                    
                    <div class="grupo-formulario">
                        <label class="checkbox-terminos">
                            <input type="checkbox" name="acepto_privacidad" required>
                            <span class="checkmark"></span>
                            Acepto la <a href="/privacidad" target="_blank">política de privacidad</a> 
                            y el tratamiento de mis datos.
                        </label>
                    </div>
                    
                    <button type="submit" class="boton boton-primario boton-grande ancho-completo">
                        <i class="fas fa-paper-plane"></i>
                        Enviar Mensaje
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Preguntas Frecuentes -->
<section class="seccion-faq">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Preguntas Frecuentes</h2>
        </div>
        <p class="subtitulo-seccion">Respuestas a las dudas más comunes</p>
        
        <div class="lista-faq">
            <div class="item-faq">
                <div class="pregunta-faq">
                    <h3>¿Qué pasa si llueve el día del tour?</h3>
                    <span class="icono-faq">+</span>
                </div>
                <div class="respuesta-faq">
                    <p>En caso de mal tiempo, el tour se pospone para otra fecha o se realiza el reembolso completo. Te contactaremos con anticipación si las condiciones climáticas no son favorables.</p>
                </div>
            </div>
            
            <div class="item-faq">
                <div class="pregunta-faq">
                    <h3>¿Los niños necesitan ir acompañados?</h3>
                    <span class="icono-faq">+</span>
                </div>
                <div class="respuesta-faq">
                    <p>Sí, los menores de 16 años deben estar acompañados por un adulto responsable. Contamos con bicicletas y equipamiento especial para niños.</p>
                </div>
            </div>
            
            <div class="item-faq">
                <div class="pregunta-faq">
                    <h3>¿Qué incluye el precio del tour?</h3>
                    <span class="icono-faq">+</span>
                </div>
                <div class="respuesta-faq">
                    <p>Incluye bicicleta, casco, guía especializado, seguro, botella de agua, degustaciones gastronómicas y acceso a todos los juegos interactivos.</p>
                </div>
            </div>
            
            <div class="item-faq">
                <div class="pregunta-faq">
                    <h3>¿Hay opciones para vegetarianos o celíacos?</h3>
                    <span class="icono-faq">+</span>
                </div>
                <div class="respuesta-faq">
                    <p>Sí, contamos con opciones para diferentes dietas. Por favor, informanos al momento de la reserva sobre cualquier requerimiento alimenticio especial.</p>
                </div>
            </div>
            
            <div class="item-faq">
                <div class="pregunta-faq">
                    <h3>¿Puedo llevar mi propia bicicleta?</h3>
                    <span class="icono-faq">+</span>
                </div>
                <div class="respuesta-faq">
                    <p>Sí, podés traer tu propia bicicleta. Sin embargo, te recomendamos usar nuestras bicicletas que están especialmente mantenidas para el circuito y cuentan con seguro.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mapa de Ubicación -->
<section class="seccion-mapa-contacto">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>¿Dónde Estamos?</h2>
        </div>
        <p class="subtitulo-seccion">Encontrános en la Estación Belgrano, punto de partida de todos nuestros tours</p>
        
        <div class="contenedor-mapa-contacto">
            <div id="mapa-contacto" class="mapa-interactivo-grande">
                <div class="placeholder-mapa">
                    <div class="contenido-placeholder">
                        <div class="icono-placeholder">📍</div>
                        <h3>Estación Belgrano</h3>
                        <p>Av. Belgrano 1250, Santa Fe</p>
                        <p>Punto de encuentro de todos los tours</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="info-ubicacion">
            <div class="tarjeta-ubicacion">
                <h3>Cómo llegar</h3>
                <div class="opciones-transporte">
                    <div class="opcion-transporte">
                        <span class="icono-transporte">🚗</span>
                        <div>
                            <strong>En auto</strong>
                            <p>Estacionamiento gratuito disponible en la estación</p>
                        </div>
                    </div>
                    <div class="opcion-transporte">
                        <span class="icono-transporte">🚌</span>
                        <div>
                            <strong>En colectivo</strong>
                            <p>Líneas 1, 5, 8 y 15 - Parada "Estación Belgrano"</p>
                        </div>
                    </div>
                    <div class="opcion-transporte">
                        <span class="icono-transporte">🚕</span>
                        <div>
                            <strong>En taxi/remis</strong>
                            <p>Decí "Estación Belgrano" - Zona céntrica</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Sistema de FAQ
document.addEventListener('DOMContentLoaded', function() {
    // FAQ interactivo
    document.querySelectorAll('.pregunta-faq').forEach(pregunta => {
        pregunta.addEventListener('click', function() {
            const item = this.parentElement;
            const respuesta = item.querySelector('.respuesta-faq');
            const icono = this.querySelector('.icono-faq');
            
            // Cerrar otros items
            document.querySelectorAll('.item-faq').forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('activo');
                    otherItem.querySelector('.respuesta-faq').style.maxHeight = null;
                    otherItem.querySelector('.icono-faq').textContent = '+';
                }
            });
            
            // Toggle item actual
            item.classList.toggle('activo');
            if (item.classList.contains('activo')) {
                respuesta.style.maxHeight = respuesta.scrollHeight + 'px';
                icono.textContent = '−';
            } else {
                respuesta.style.maxHeight = null;
                icono.textContent = '+';
            }
        });
    });
    
    // Validación del formulario
    const formulario = document.getElementById('formulario-contacto');
    formulario.addEventListener('submit', function(e) {
        const terminos = document.querySelector('input[name="acepto_privacidad"]');
        if (!terminos.checked) {
            e.preventDefault();
            alert('Debés aceptar la política de privacidad para enviar el mensaje.');
            terminos.focus();
        }
    });
    
    // Contador de caracteres para el mensaje
    const textarea = document.getElementById('mensaje');
    const contador = document.createElement('div');
    contador.className = 'contador-caracteres';
    contador.textContent = '0/1000 caracteres';
    textarea.parentNode.appendChild(contador);
    
    textarea.addEventListener('input', function() {
        const longitud = this.value.length;
        contador.textContent = `${longitud}/1000 caracteres`;
        
        if (longitud > 1000) {
            contador.style.color = 'var(--color-error)';
        } else if (longitud > 800) {
            contador.style.color = 'var(--color-advertencia)';
        } else {
            contador.style.color = 'var(--color-texto-medio)';
        }
    });
});

// Inicializar mapa de contacto
function inicializarMapaContacto() {
    // Aquí iría la inicialización del mapa con Leaflet/Google Maps
    console.log('Inicializando mapa de contacto...');
}
</script>
