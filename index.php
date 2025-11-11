<?php
/**
 * Página de Inicio - Ruta Rieles & Flores
 */

// Incluir configuración REAL con base de datos
require_once 'configuracion/config-real.php';

// Obtener datos para la página principal
$paradas_destacadas = obtenerParadasDestacadas(3);
$proximo_tour = obtenerProximoTour();

// Si hay errores, continuar con datos de ejemplo
if (empty($paradas_destacadas)) {
    error_log("No se pudieron cargar las paradas destacadas desde BD");
}

// Estadísticas del circuito
$total_paradas = 7;
$total_distancia = 5.2;
$total_tiempo = 180; // 3 horas

// Variables para el header
$page_title = "Ruta Rieles & Flores - Circuito Turístico en Bicicleta";
$meta_description = "Descubre Santa Fe sobre dos ruedas. Circuito histórico, natural y gastronómico por los barrios Candioti Norte y Alvear.";
$current_page = 'inicio';

// Incluir header
require_once 'includes/header-completo.php';
?>

<!-- Hero Section -->
<section class="hero-index">
    <div class="fondo-hero">
        <div class="overlay-hero"></div>
    </div>
    <div class="contenido-hero">
        <div class="badge-hero">
            <span>✨ Experiencia Familiar</span>
        </div>
        <h1 class="titulo-hero">
            <span class="linea-titulo">Descubre Santa Fe</span>
            <span class="linea-titulo">Sobre Dos Ruedas</span>
        </h1>
        <p class="descripcion-hero">
            Un recorrido único que combina la historia del ferrocarril, la belleza de la flora nativa 
            y los sabores auténticos de nuestra ciudad. Perfecto para familias.
        </p>
        
        <div class="acciones-hero">
            <a href="<?php echo URL_SITIO; ?>/reservas.php" class="boton boton-primario boton-grande">
                <span class="icono-boton">🚴‍♂️</span>
                Reservar Tour
            </a>
            <a href="#circuito" class="boton boton-secundario boton-grande">
                <span class="icono-boton">ℹ️</span>
                Conocer Más
            </a>
        </div>
        
        <?php if ($proximo_tour): ?>
        <div class="info-proximo-tour">
            <div class="badge-tour">
                <span class="fecha-tour">
                    📅 Próximo tour: <?php echo formatearFecha($proximo_tour['fecha'], 'corto'); ?> 
                    a las <?php echo $proximo_tour['hora']; ?>
                </span>
                <span class="cupos-tour">
                    🎫 <?php echo $proximo_tour['cupos_disponibles']; ?> cupos disponibles
                </span>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="indicador-scroll">
        <span>Scroll para descubrir</span>
        <div class="flecha-scroll"></div>
    </div>
</section>

<!-- Sección de Estadísticas -->
<section class="seccion-estadisticas">
    <div class="contenedor-estadisticas">
        <div class="grid-estadisticas">
            <div class="tarjeta-estadistica">
                <div class="numero-estadistica"><?php echo $total_paradas; ?></div>
                <div class="etiqueta-estadistica">Paradas Únicas</div>
            </div>
            <div class="tarjeta-estadistica">
                <div class="numero-estadistica"><?php echo $total_distancia; ?>km</div>
                <div class="etiqueta-estadistica">Recorrido Total</div>
            </div>
            <div class="tarjeta-estadistica">
                <div class="numero-estadistica"><?php echo formatearDuracion($total_tiempo); ?></div>
                <div class="etiqueta-estadistica">Duración Aprox.</div>
            </div>
            <div class="tarjeta-estadistica">
                <div class="numero-estadistica">100+</div>
                <div class="etiqueta-estadistica">Familias Felices</div>
            </div>
        </div>
    </div>
</section>

<!-- Sección Acerca del Circuito -->
<section class="seccion-acerca" id="circuito">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Un Circuito con Historia y Naturaleza</h2>
        </div>
        <p class="subtitulo-seccion">
            Pedaleando por los barrios Candioti Norte y Alvear, desde la Estación Belgrano
        </p>
        
        <div class="grid-acerca">
            <div class="tarjeta-acerca">
                <div class="icono-acerca">🏛️</div>
                <h3 class="titulo-acerca">Historia Viva</h3>
                <p>Reviví la era dorada del ferrocarril en Santa Fe y su impacto en el desarrollo de la ciudad.</p>
                <ul class="lista-caracteristicas">
                    <li>Estación Belgrano - Punto de partida</li>
                    <li>Archivos históricos fotográficos</li>
                    <li>Anécdotas de la época ferroviaria</li>
                </ul>
            </div>
            
            <div class="tarjeta-acerca">
                <div class="icono-acerca">🌿</div>
                <h3 class="titulo-acerca">Naturaleza Urbana</h3>
                <p>Descubrí la flora nativa y los espacios verdes que hacen única a nuestra ciudad.</p>
                <ul class="lista-caracteristicas">
                    <li>Identificación de especies nativas</li>
                    <li>Jardín de los Sentidos</li>
                    <li>Árboles históricos del barrio</li>
                </ul>
            </div>
            
            <div class="tarjeta-acerca">
                <div class="icono-acerca">🍽️</div>
                <h3 class="titulo-acerca">Sabores Locales</h3>
                <p>Degustá la mejor gastronomía santafesina en paradas seleccionadas.</p>
                <ul class="lista-caracteristicas">
                    <li>Productos regionales</li>
                    <li>Degustaciones incluidas</li>
                    <li>Recomendaciones gastronómicas</li>
                </ul>
            </div>
        </div>
        
        <div class="texto-centro margen-superior-auto">
            <a href="<?php echo URL_SITIO; ?>/circuito.php" class="boton boton-contorno">
                <span class="icono-boton">🗺️</span>
                Ver Recorrido Completo
            </a>
        </div>
    </div>
</section>

<!-- Sección Paradas Destacadas -->
<section class="seccion-paradas-destacadas">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Paradas Destacadas</h2>
        </div>
        <p class="subtitulo-seccion">Algunos de los puntos más emblemáticos de nuestro circuito</p>
        
        <div class="grid-paradas-destacadas">
            <?php if (!empty($paradas_destacadas)): ?>
                <?php foreach ($paradas_destacadas as $index => $parada): ?>
                <article class="tarjeta tarjeta-parada animacion-entrada retraso-<?php echo $index + 1; ?>">
                    <div class="imagen-tarjeta">
                        <img src="<?php echo $parada['imagen']; ?>" alt="<?php echo htmlspecialchars($parada['nombre']); ?>">
                        <div class="overlay-imagen"></div>
                        <div class="badge-tarjeta badge-<?php echo $parada['tipo_actividad'] ?? 'historica'; ?>">
                            <?php 
                            $tipos = [
                                'historica' => '🏛️ Histórica',
                                'natural' => '🌿 Natural', 
                                'gastronomica' => '🍽️ Gastronómica',
                                'recreativa' => '🎪 Recreativa'
                            ];
                            echo $tipos[$parada['tipo_actividad'] ?? 'historica'];
                            ?>
                        </div>
                    </div>
                    
                    <div class="contenido-tarjeta">
                        <div class="cabecera-tarjeta">
                            <h3 class="titulo-tarjeta"><?php echo htmlspecialchars($parada['nombre']); ?></h3>
                            <p class="subtitulo-tarjeta"><?php echo htmlspecialchars($parada['descripcion_corta']); ?></p>
                        </div>
                        
                        <div class="cuerpo-tarjeta">
                            <div class="metadatos-tarjeta">
                                <div class="item-metadato">
                                    <span class="icono-metadato">⏱️</span>
                                    <span><?php echo $parada['tiempo_estimado'] ?? 15; ?> min</span>
                                </div>
                                <div class="item-metadato">
                                    <span class="icono-metadato">📏</span>
                                    <span><?php echo $parada['distancia'] ?? '0.0'; ?> km</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="pie-tarjeta">
                            <button class="boton boton-contorno boton-pequeno ancho-completo" 
                                    onclick="abrirModalParada(<?php echo $parada['id']; ?>)">
                                Ver Detalles Completos
                            </button>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Paradas de ejemplo si no hay datos -->
                <article class="tarjeta tarjeta-parada">
                    <div class="imagen-tarjeta">
                        <img src="<?php echo URL_SITIO; ?>/assets/images/paradas/estacion-belgrano.jpg" alt="Estación Belgrano">
                        <div class="overlay-imagen"></div>
                        <div class="badge-tarjeta badge-historica">🏛️ Histórica</div>
                    </div>
                    <div class="contenido-tarjeta">
                        <h3 class="titulo-tarjeta">Estación Belgrano</h3>
                        <p class="subtitulo-tarjeta">Punto de partida de nuestro circuito histórico</p>
                        <div class="pie-tarjeta">
                            <button class="boton boton-contorno boton-pequeno ancho-completo">
                                Ver Detalles Completos
                            </button>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        </div>
        
        <div class="texto-centro margen-superior-auto">
            <a href="<?php echo URL_SITIO; ?>/paradas.php" class="boton boton-primario">
                <span class="icono-boton">📋</span>
                Ver Todas las Paradas
            </a>
        </div>
    </div>
</section>

<!-- Script para el modal -->
<script>
function abrirModalParada(paradaId) {
    // Implementar la apertura del modal
    console.log('Abrir modal para parada:', paradaId);
    alert('Funcionalidad de modal para parada ' + paradaId + ' - Por implementar');
}
</script>

<?php
// Incluir footer
require_once 'includes/footer.php';
?>
