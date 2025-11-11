<?php
require_once '../configuracion/config-real.php';

$page_title = "Paradas - Ruta Rieles & Flores";
$meta_description = "Todas las paradas del circuito";
$current_page = 'paradas';

require_once '../includes/header-completo.php';
?>
<?php
/**
 * Página: Paradas - Ruta Rieles & Flores
 * Muestra todas las paradas del circuito con filtros
 */

// Obtener parámetros de filtro
$tipo_filtro = $_GET['tipo'] ?? 'todos';
$busqueda = $_GET['busqueda'] ?? '';

// Construir consulta con filtros
$consulta_base = "
    SELECT p.*, 
           COUNT(DISTINCT j.id) as cantidad_juegos,
           COUNT(DISTINCT g.id) as cantidad_gastronomia
    FROM paradas p
    LEFT JOIN juegos j ON p.id = j.parada_id AND j.activo = TRUE
    LEFT JOIN gastronomia g ON p.id = g.parada_id AND g.activo = TRUE
    WHERE p.activa = TRUE
";

$parametros = [];

// Aplicar filtros
if ($tipo_filtro !== 'todos') {
    $consulta_base .= " AND p.tipo_actividad = ?";
    $parametros[] = $tipo_filtro;
}

if (!empty($busqueda)) {
    $consulta_base .= " AND (p.nombre LIKE ? OR p.descripcion_corta LIKE ? OR p.descripcion_larga LIKE ?)";
    $termino_busqueda = "%$busqueda%";
    $parametros[] = $termino_busqueda;
    $parametros[] = $termino_busqueda;
    $parametros[] = $termino_busqueda;
}

$consulta_base .= " GROUP BY p.id ORDER BY p.orden ASC";

// Ejecutar consulta
try {
    $declaracion = $conexion->prepare($consulta_base);
    $declaracion->execute($parametros);
    $paradas = $declaracion->fetchAll();
    
    // Contadores por tipo para los filtros
    $contador_tipos = [
        'todos' => count($paradas),
        'historica' => 0,
        'natural' => 0,
        'gastronomica' => 0,
        'recreativa' => 0
    ];
    
    foreach ($paradas as $parada) {
        if (isset($contador_tipos[$parada['tipo_actividad']])) {
            $contador_tipos[$parada['tipo_actividad']]++;
        }
    }
    
} catch (PDOException $e) {
    error_log("Error al cargar paradas: " . $e->getMessage());
    $paradas = [];
    $contador_tipos = [
        'todos' => 0,
        'historica' => 0,
        'natural' => 0,
        'gastronomica' => 0,
        'recreativa' => 0
    ];
}
?>

<!-- Hero Section de Paradas -->
<section class="hero-paradas">
    <div class="fondo-hero">
        <div class="overlay-hero"></div>
    </div>
    <div class="contenido-hero">
        <h1 class="titulo-hero">Todas las Paradas</h1>
        <p class="descripcion-hero">
            Descubrí cada punto de nuestro circuito. Historia, naturaleza, gastronomía y diversión 
            en <?php echo count($paradas); ?> paradas únicas.
        </p>
    </div>
</section>

<!-- Filtros y Búsqueda -->
<section class="seccion-filtros">
    <div class="contenedor">
        <div class="contenedor-filtros">
            <!-- Barra de Búsqueda -->
            <div class="barra-busqueda">
                <form method="GET" class="formulario-busqueda">
                    <div class="grupo-busqueda">
                        <input type="text" 
                               name="busqueda" 
                               value="<?php echo htmlspecialchars($busqueda); ?>" 
                               placeholder="Buscar paradas..." 
                               class="campo-busqueda">
                        <button type="submit" class="boton-busqueda">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Filtros por Tipo -->
            <div class="filtros-tipo">
                <h3>Filtrar por tipo:</h3>
                <div class="botones-filtro">
                    <a href="?tipo=todos&busqueda=<?php echo urlencode($busqueda); ?>" 
                       class="filtro-boton <?php echo $tipo_filtro == 'todos' ? 'activo' : ''; ?>">
                        <span class="icono-filtro">🔍</span>
                        Todas
                        <span class="contador-filtro">(<?php echo $contador_tipos['todos']; ?>)</span>
                    </a>
                    
                    <a href="?tipo=historica&busqueda=<?php echo urlencode($busqueda); ?>" 
                       class="filtro-boton <?php echo $tipo_filtro == 'historica' ? 'activo' : ''; ?>">
                        <span class="icono-filtro">🏛️</span>
                        Históricas
                        <span class="contador-filtro">(<?php echo $contador_tipos['historica']; ?>)</span>
                    </a>
                    
                    <a href="?tipo=natural&busqueda=<?php echo urlencode($busqueda); ?>" 
                       class="filtro-boton <?php echo $tipo_filtro == 'natural' ? 'activo' : ''; ?>">
                        <span class="icono-filtro">🌿</span>
                        Naturales
                        <span class="contador-filtro">(<?php echo $contador_tipos['natural']; ?>)</span>
                    </a>
                    
                    <a href="?tipo=gastronomica&busqueda=<?php echo urlencode($busqueda); ?>" 
                       class="filtro-boton <?php echo $tipo_filtro == 'gastronomica' ? 'activo' : ''; ?>">
                        <span class="icono-filtro">🍽️</span>
                        Gastronómicas
                        <span class="contador-filtro">(<?php echo $contador_tipos['gastronomica']; ?>)</span>
                    </a>
                    
                    <a href="?tipo=recreativa&busqueda=<?php echo urlencode($busqueda); ?>" 
                       class="filtro-boton <?php echo $tipo_filtro == 'recreativa' ? 'activo' : ''; ?>">
                        <span class="icono-filtro">🎪</span>
                        Recreativas
                        <span class="contador-filtro">(<?php echo $contador_tipos['recreativa']; ?>)</span>
                    </a>
                </div>
            </div>
            
            <!-- Resultados de Búsqueda -->
            <?php if (!empty($busqueda)): ?>
            <div class="resultados-busqueda">
                <p>
                    <strong><?php echo count($paradas); ?></strong> 
                    resultado(s) para: "<?php echo htmlspecialchars($busqueda); ?>"
                    <a href="?" class="limpiar-busqueda">Limpiar búsqueda</a>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Grid de Paradas -->
<section class="seccion-paradas">
    <div class="contenedor">
        <?php if (!empty($paradas)): ?>
            <div class="grid-paradas">
                <?php foreach ($paradas as $parada): ?>
                <article class="tarjeta tarjeta-parada-completa" 
                         data-tipo="<?php echo $parada['tipo_actividad']; ?>"
                         data-orden="<?php echo $parada['orden']; ?>">
                    <div class="imagen-tarjeta">
                        <img src="<?php echo $parada['imagen']; ?>" alt="<?php echo htmlspecialchars($parada['nombre']); ?>">
                        <div class="overlay-imagen"></div>
                        <div class="badge-tarjeta badge-<?php echo $parada['tipo_actividad']; ?>">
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
                        <div class="numero-parada">
                            Parada <?php echo $parada['orden']; ?>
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
                        </div>
                        
                        <div class="pie-tarjeta">
                            <div class="acciones-parada">
                                <button class="boton boton-contorno boton-pequeno" 
                                        onclick="abrirModalParada(<?php echo $parada['id']; ?>)">
                                    Ver Detalles
                                </button>
                                <?php if ($parada['cantidad_juegos'] > 0): ?>
                                <a href="<?php echo URL_SITIO; ?>/juegos?parada=<?php echo $parada['id']; ?>" 
                                   class="boton boton-primario boton-pequeno">
                                    <span class="icono-boton">🎮</span>
                                    Juegos
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Estado vacío -->
            <div class="estado-vacio">
                <div class="icono-estado">🔍</div>
                <h3>No se encontraron paradas</h3>
                <p>
                    <?php if (!empty($busqueda)): ?>
                    No hay resultados para "<?php echo htmlspecialchars($busqueda); ?>". 
                    Probá con otros términos o <a href="?">mostrar todas las paradas</a>.
                    <?php else: ?>
                    No hay paradas disponibles con los filtros seleccionados.
                    <?php endif; ?>
                </p>
                <a href="?" class="boton boton-primario">Ver Todas las Paradas</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Mapa de Todas las Paradas -->
<section class="seccion-mapa-paradas">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Mapa de Todas las Paradas</h2>
        </div>
        <p class="subtitulo-seccion">Visualizá la ubicación de todas las paradas en el circuito</p>
        
        <div class="contenedor-mapa-completo">
            <div id="mapa-paradas" class="mapa-interactivo-grande">
                <div class="placeholder-mapa">
                    <div class="contenido-placeholder">
                        <div class="icono-placeholder">🗺️</div>
                        <h3>Mapa de Paradas</h3>
                        <p>Cargando todas las paradas del circuito...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Scripts específicos para paradas -->
<script>
// Datos para el mapa de paradas
const datosParadas = {
    paradas: <?php echo json_encode($paradas); ?>,
    filtros: {
        tipo: '<?php echo $tipo_filtro; ?>',
        busqueda: '<?php echo $busqueda; ?>'
    }
};

// Inicializar mapa de paradas
document.addEventListener('DOMContentLoaded', function() {
    if (typeof inicializarMapaParadas === 'function') {
        inicializarMapaParadas(datosParadas);
    }
    
    // Animaciones de filtrado
    const tarjetasParadas = document.querySelectorAll('.tarjeta-parada-completa');
    tarjetasParadas.forEach(tarjeta => {
        tarjeta.style.opacity = '0';
        tarjeta.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            tarjeta.style.transition = 'all 0.6s ease';
            tarjeta.style.opacity = '1';
            tarjeta.style.transform = 'translateY(0)';
        }, 100);
    });
});

// Función para abrir modal de parada (reutilizable)
function abrirModalParada(idParada) {
    fetch(`/api/paradas.php?id=${idParada}`)
        .then(respuesta => respuesta.json())
        .then(parada => {
            // Aquí iría el código del modal similar al de circuito.php
            console.log('Abrir modal para:', parada.nombre);
            alert(`Modal para: ${parada.nombre}\n\nEsta funcionalidad se implementará con el sistema de modales.`);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los detalles de la parada.');
        });
}

// Búsqueda en tiempo real (opcional)
document.querySelector('.campo-busqueda')?.addEventListener('input', function(e) {
    const termino = e.target.value.toLowerCase();
    const tarjetas = document.querySelectorAll('.tarjeta-parada-completa');
    
    tarjetas.forEach(tarjeta => {
        const titulo = tarjeta.querySelector('.titulo-tarjeta').textContent.toLowerCase();
        const descripcion = tarjeta.querySelector('.subtitulo-tarjeta').textContent.toLowerCase();
        const tipo = tarjeta.getAttribute('data-tipo');
        
        const coincideTexto = titulo.includes(termino) || descripcion.includes(termino);
        const coincideTipo = datosParadas.filtros.tipo === 'todos' || tipo === datosParadas.filtros.tipo;
        
        if (coincideTexto && coincideTipo) {
            tarjeta.style.display = 'block';
        } else {
            tarjeta.style.display = 'none';
        }
    });
});
</script>
