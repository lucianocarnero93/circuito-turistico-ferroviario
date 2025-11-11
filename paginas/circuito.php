<?php
require_once '../configuracion/config-real.php';

$page_title = "Circuito - Ruta Rieles & Flores";
$meta_description = "Conoce nuestro circuito completo";
$current_page = 'circuito';

require_once '../includes/header-completo.php';
?>
<?php
/**
 * Página: El Circuito - Ruta Rieles & Flores
 * Muestra información detallada del recorrido
 */

// Obtener todas las paradas del circuito
try {
    $consulta = "
        SELECT p.*, 
               COUNT(DISTINCT j.id) as cantidad_juegos,
               COUNT(DISTINCT g.id) as cantidad_gastronomia
        FROM paradas p
        LEFT JOIN juegos j ON p.id = j.parada_id AND j.activo = TRUE
        LEFT JOIN gastronomia g ON p.id = g.parada_id AND g.activo = TRUE
        WHERE p.activa = TRUE
        GROUP BY p.id
        ORDER BY p.orden ASC
    ";
    $declaracion = $conexion->prepare($consulta);
    $declaracion->execute();
    $paradas = $declaracion->fetchAll();
    
    // Calcular estadísticas del circuito
    $total_paradas = count($paradas);
    $total_tiempo = array_sum(array_column($paradas, 'tiempo_estimado'));
    $total_distancia = !empty($paradas) ? end($paradas)['distancia'] : 0;
    
} catch (PDOException $e) {
    error_log("Error al cargar paradas: " . $e->getMessage());
    $paradas = [];
    $total_paradas = 0;
    $total_tiempo = 180;
    $total_distancia = 5.2;
}
?>

<!-- Hero Section del Circuito -->
<section class="hero-circuito">
    <div class="fondo-hero">
        <div class="overlay-hero"></div>
    </div>
    <div class="contenido-hero">
        <h1 class="titulo-hero">El Circuito Completo</h1>
        <p class="descripcion-hero">
            Un recorrido de <?php echo $total_distancia; ?>km con <?php echo $total_paradas; ?> paradas únicas, 
            diseñado para disfrutar en familia mientras descubrís Santa Fe.
        </p>
        
        <div class="estadisticas-circuito">
            <div class="tarjeta-estadistica-circuito">
                <div class="icono-estadistica">📏</div>
                <div class="info-estadistica">
                    <span class="numero-estadistica"><?php echo $total_distancia; ?>km</span>
                    <span class="etiqueta-estadistica">Distancia Total</span>
                </div>
            </div>
            <div class="tarjeta-estadistica-circuito">
                <div class="icono-estadistica">⏱️</div>
                <div class="info-estadistica">
                    <span class="numero-estadistica"><?php echo formatearDuracion($total_tiempo); ?></span>
                    <span class="etiqueta-estadistica">Duración Aprox.</span>
                </div>
            </div>
            <div class="tarjeta-estadistica-circuito">
                <div class="icono-estadistica">🚴‍♂️</div>
                <div class="info-estadistica">
                    <span class="numero-estadistica"><?php echo $total_paradas; ?></span>
                    <span class="etiqueta-estadistica">Paradas</span>
                </div>
            </div>
            <div class="tarjeta-estadistica-circuito">
                <div class="icono-estadistica">🎯</div>
                <div class="info-estadistica">
                    <span class="numero-estadistica">Fácil</span>
                    <span class="etiqueta-estadistica">Dificultad</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mapa Interactivo del Circuito -->
<section class="seccion-mapa">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Mapa del Recorrido</h2>
        </div>
        <p class="subtitulo-seccion">Seguí el trayecto y descubrí cada parada</p>
        
        <div class="contenedor-mapa">
            <div id="mapa-circuito" class="mapa-interactivo">
                <div class="placeholder-mapa">
                    <div class="contenido-placeholder">
                        <div class="icono-placeholder">🗺️</div>
                        <h3>Mapa Interactivo</h3>
                        <p>Cargando el recorrido...</p>
                    </div>
                </div>
            </div>
            
            <div class="leyenda-mapa">
                <h4>Leyenda del Circuito</h4>
                <div class="items-leyenda">
                    <div class="item-leyenda">
                        <span class="color-leyenda historica"></span>
                        <span>Parada Histórica</span>
                    </div>
                    <div class="item-leyenda">
                        <span class="color-leyenda natural"></span>
                        <span>Parada Natural</span>
                    </div>
                    <div class="item-leyenda">
                        <span class="color-leyenda gastronomica"></span>
                        <span>Parada Gastronómica</span>
                    </div>
                    <div class="item-leyenda">
                        <span class="color-leyenda recreativa"></span>
                        <span>Parada Recreativa</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Detalle de Paradas con Timeline -->
<section class="seccion-paradas">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Nuestras Paradas</h2>
        </div>
        <p class="subtitulo-seccion">Cada punto del circuito tiene una historia especial</p>
        
        <div class="linea-tiempo">
            <?php foreach ($paradas as $indice => $parada): ?>
            <div class="item-tiempo" data-aos="fade-up" data-aos-delay="<?php echo $indice * 100; ?>">
                <div class="marcador-tiempo">
                    <span class="numero-marcador"><?php echo $indice + 1; ?></span>
                    <div class="icono-marcador"><?php echo $parada['icono']; ?></div>
                </div>
                
                <div class="contenido-tiempo">
                    <div class="tarjeta tarjeta-parada-horizontal">
                        <div class="imagen-tarjeta">
                            <img src="<?php echo $parada['imagen']; ?>" alt="<?php echo htmlspecialchars($parada['nombre']); ?>">
                            <div class="badge-tipo-parada <?php echo $parada['tipo_actividad']; ?>">
                                <?php 
                                $tipos = [
                                    'historica' => '🏛️ Histórica',
                                    'natural' => '🌿 Natural', 
                                    'gastronomica' => '🍽️ Gastronómica',
                                    'recreativa' => '🎪 Recreativa'
                                ];
                                echo $tipos[$parada['tipo_actividad']];
                                ?>
                            </div>
                        </div>
                        
                        <div class="contenido-tarjeta">
                            <h3 class="titulo-tarjeta"><?php echo htmlspecialchars($parada['nombre']); ?></h3>
                            <p class="descripcion-tarjeta"><?php echo htmlspecialchars($parada['descripcion_corta']); ?></p>
                            
                            <div class="metadatos-parada">
                                <div class="item-metadato">
                                    <span class="icono-metadato">⏱️</span>
                                    <span><?php echo $parada['tiempo_estimado']; ?> min</span>
                                </div>
                                <div class="item-metadato">
                                    <span class="icono-metadato">📏</span>
                                    <span><?php echo $parada['distancia']; ?> km</span>
                                </div>
                                <?php if ($parada['cantidad_juegos'] > 0): ?>
                                <div class="item-metadato">
                                    <span class="icono-metadato">🎮</span>
                                    <span><?php echo $parada['cantidad_juegos']; ?> juego(s)</span>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="caracteristicas-parada">
                                <?php if ($parada['cantidad_juegos'] > 0): ?>
                                <span class="etiqueta-caracteristica">🎯 Juegos Interactivos</span>
                                <?php endif; ?>
                                <?php if ($parada['cantidad_gastronomia'] > 0): ?>
                                <span class="etiqueta-caracteristica">🍽️ Opciones Gastronómicas</span>
                                <?php endif; ?>
                                <?php if ($parada['destacada']): ?>
                                <span class="etiqueta-caracteristica destacada">⭐ Destacada</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="acciones-parada">
                                <button class="boton boton-contorno boton-pequeno" 
                                        onclick="abrirModalParada(<?php echo $parada['id']; ?>)">
                                    Ver Detalles Completos
                                </button>
                                <?php if ($parada['cantidad_juegos'] > 0): ?>
                                <a href="<?php echo URL_SITIO; ?>/juegos?parada=<?php echo $parada['id']; ?>" 
                                   class="boton boton-primario boton-pequeno">
                                    <span class="icono-boton">🎮</span>
                                    Ver Juegos
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Información Práctica -->
<section class="seccion-informacion-practica">
    <div class="contenedor">
        <div class="grid-informacion">
            <!-- Qué incluye -->
            <div class="tarjeta-informacion">
                <div class="icono-informacion">✅</div>
                <h3>¿Qué incluye?</h3>
                <ul class="lista-informacion">
                    <li>Bicicleta y casco para cada participante</li>
                    <li>Guía especializado bilingüe (español/inglés)</li>
                    <li>Seguro de accidentes personales</li>
                    <li>Botella de agua reutilizable</li>
                    <li>Degustaciones gastronómicas</li>
                    <li>Acceso a todos los juegos interactivos</li>
                    <li>Fotos del recorrido (vía email)</li>
                </ul>
            </div>
            
            <!-- Recomendaciones -->
            <div class="tarjeta-informacion">
                <div class="icono-informacion">👕</div>
                <h3>Recomendaciones</h3>
                <ul class="lista-informacion">
                    <li>Ropa cómoda y calzado deportivo</li>
                    <li>Protector solar y gorro</li>
                    <li>Mochila pequeña para pertenencias</li>
                    <li>Cámara o smartphone para fotos</li>
                    <li>Dinero extra para compras opcionales</li>
                    <li>Buena actitud y energía</li>
                </ul>
            </div>
            
            <!-- Punto de Encuentro -->
            <div class="tarjeta-informacion">
                <div class="icono-informacion">📍</div>
                <h3>Punto de Encuentro</h3>
                <div class="info-encuentro">
                    <strong>Estación Belgrano</strong>
                    <p>Av. Belgrano 1250, Santa Fe</p>
                    <p>15 minutos antes de la hora del tour</p>
                    <div class="tiempo-encuentro">
                        <span class="badge-tiempo">⏰ Llegar 15 min antes</span>
                    </div>
                </div>
            </div>
            
            <!-- Precios -->
            <div class="tarjeta-informacion tarjeta-precios">
                <div class="icono-informacion">💰</div>
                <h3>Precios</h3>
                <div class="lista-precios">
                    <div class="item-precio">
                        <span class="etiqueta-precio">Adulto</span>
                        <span class="monto-precio">$2.500</span>
                    </div>
                    <div class="item-precio">
                        <span class="etiqueta-precio">Niño (6-12 años)</span>
                        <span class="monto-precio">$1.500</span>
                    </div>
                    <div class="item-precio destacado">
                        <span class="etiqueta-precio">Pack Familiar</span>
                        <span class="monto-precio">$6.000</span>
                        <small>(2 adultos + 2 niños)</small>
                    </div>
                    <div class="item-precio">
                        <span class="etiqueta-precio">Menores de 6 años</span>
                        <span class="monto-precio">Gratis</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="seccion-cta">
    <div class="contenedor">
        <div class="contenido-cta">
            <h2>¿Te gustó el recorrido?</h2>
            <p>Reservá tu lugar y viví esta experiencia única en Santa Fe</p>
            <div class="acciones-cta">
                <a href="<?php echo URL_SITIO; ?>/reservas" class="boton boton-primario boton-grande">
                    <span class="icono-boton">🚴‍♀️</span>
                    Reservar Mi Tour
                </a>
                <a href="<?php echo URL_SITIO; ?>/contacto" class="boton boton-secundario">
                    <span class="icono-boton">💬</span>
                    Consultar Dudas
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Modal para Detalles de Parada -->
<div id="modalParada" class="modal">
    <div class="contenido-modal modal-grande">
        <span class="cerrar-modal">&times;</span>
        <div id="cuerpo-modal-parada">
            <!-- Contenido cargado dinámicamente -->
        </div>
    </div>
</div>

<!-- Scripts específicos para la página del circuito -->
<script>
// Datos para el mapa
const datosCircuito = {
    paradas: <?php echo json_encode($paradas); ?>,
    ruta: {
        distanciaTotal: <?php echo $total_distancia; ?>,
        tiempoTotal: <?php echo $total_tiempo; ?>,
        paradasTotal: <?php echo $total_paradas; ?>
    }
};

// Inicializar mapa cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    if (typeof inicializarMapaCircuito === 'function') {
        inicializarMapaCircuito(datosCircuito);
    }
});

// Modal para detalles de parada
function abrirModalParada(idParada) {
    fetch(`/api/paradas.php?id=${idParada}`)
        .then(respuesta => respuesta.json())
        .then(parada => {
            document.getElementById('cuerpo-modal-parada').innerHTML = `
                <div class="modal-parada">
                    <div class="cabecera-modal">
                        <h2>${parada.nombre}</h2>
                        <span class="icono-parada">${parada.icono}</span>
                    </div>
                    
                    <div class="grid-modal">
                        <div class="imagen-modal">
                            <img src="${parada.imagen}" alt="${parada.nombre}">
                            <div class="overlay-imagen">
                                <span class="tipo-parada ${parada.tipo_actividad}">
                                    ${obtenerTextoPorTipo(parada.tipo_actividad)}
                                </span>
                            </div>
                        </div>
                        
                        <div class="detalles-modal">
                            <div class="seccion-detalle">
                                <h3>Descripción</h3>
                                <p>${parada.descripcion_larga || parada.descripcion_corta}</p>
                            </div>
                            
                            <div class="metadatos-detalle">
                                <div class="grid-metadatos">
                                    <div class="tarjeta-metadato">
                                        <span class="icono-metadato">⏱️</span>
                                        <div class="info-metadato">
                                            <strong>Duración</strong>
                                            <span>${parada.tiempo_estimado} minutos</span>
                                        </div>
                                    </div>
                                    <div class="tarjeta-metadato">
                                        <span class="icono-metadato">📏</span>
                                        <div class="info-metadato">
                                            <strong>Distancia</strong>
                                            <span>${parada.distancia} km</span>
                                        </div>
                                    </div>
                                    <div class="tarjeta-metadato">
                                        <span class="icono-metadato">📍</span>
                                        <div class="info-metadato">
                                            <strong>Parada N°</strong>
                                            <span>${parada.orden}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            ${parada.qr_data ? `
                            <div class="seccion-detalle">
                                <h3>Código QR</h3>
                                <div class="contenedor-qr">
                                    <img src="/api/qr-generador.php?data=${encodeURIComponent(parada.qr_data)}" 
                                         alt="QR Code ${parada.nombre}">
                                    <p>Escaneá este código en la parada para acceder a contenido exclusivo</p>
                                </div>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('modalParada').style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('cuerpo-modal-parada').innerHTML = `
                <div class="error-modal">
                    <p>Error al cargar la información de la parada.</p>
                </div>
            `;
            document.getElementById('modalParada').style.display = 'block';
        });
}

// Función auxiliar para tipos de parada
function obtenerTextoPorTipo(tipo) {
    const tipos = {
        'historica': '🏛️ Parada Histórica',
        'natural': '🌿 Parada Natural',
        'gastronomica': '🍽️ Parada Gastronómica', 
        'recreativa': '🎪 Parada Recreativa'
    };
    return tipos[tipo] || '📍 Parada';
}

// Cerrar modal
document.querySelector('.cerrar-modal').addEventListener('click', function() {
    document.getElementById('modalParada').style.display = 'none';
});

// Cerrar modal al hacer click fuera
window.addEventListener('click', function(evento) {
    const modal = document.getElementById('modalParada');
    if (evento.target === modal) {
        modal.style.display = 'none';
    }
});
</script>
