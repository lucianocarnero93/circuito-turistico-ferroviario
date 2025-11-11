<?php
require_once '../configuracion/config-real.php';

$page_title = "Gastronomía - Ruta Rieles & Flores";
$meta_description = "Opciones gastronómicas del circuito";
$current_page = 'gastronomia';

require_once '../includes/header-completo.php';
?>
<?php
require_once '../configuracion/config-real.php';

$page_title = "Gastronomía - Ruta Rieles & Flores";
$meta_description = "Opciones gastronómicas del circuito";
$current_page = 'gastronomia';

require_once '../includes/header-completo.php';
?>
<?php
/**
 * Página: Gastronomía - Ruta Rieles & Flores
 * Opciones gastronómicas del circuito
 */

// Obtener opciones gastronómicas
try {
    $consulta = "
        SELECT g.*, p.nombre as parada_nombre, p.orden as parada_orden
        FROM gastronomia g
        LEFT JOIN paradas p ON g.parada_id = p.id
        WHERE g.activo = TRUE
        ORDER BY p.orden ASC, g.recomendado DESC, g.nombre ASC
    ";
    $declaracion = $conexion->prepare($consulta);
    $declaracion->execute();
    $opciones_gastronomicas = $declaracion->fetchAll();
    
    // Agrupar por parada
    $gastronomia_por_parada = [];
    foreach ($opciones_gastronomicas as $opcion) {
        $parada_id = $opcion['parada_id'];
        if (!isset($gastronomia_por_parada[$parada_id])) {
            $gastronomia_por_parada[$parada_id] = [
                'parada_nombre' => $opcion['parada_nombre'],
                'parada_orden' => $opcion['parada_orden'],
                'opciones' => []
            ];
        }
        $gastronomia_por_parada[$parada_id]['opciones'][] = $opcion;
    }
    
} catch (PDOException $e) {
    error_log("Error al cargar opciones gastronómicas: " . $e->getMessage());
    $gastronomia_por_parada = [];
}
?>

<!-- Hero Section de Gastronomía -->
<section class="hero-gastronomia">
    <div class="fondo-hero">
        <div class="overlay-hero"></div>
    </div>
    <div class="contenido-hero">
        <h1 class="titulo-hero">Sabores de Santa Fe</h1>
        <p class="descripcion-hero">
            Descubrí la mejor gastronomía local en cada parada de nuestro circuito. 
            Productos regionales, cafés temáticos y sabores auténticos.
        </p>
        
        <div class="estadisticas-gastronomia">
            <div class="estadistica-gastronomia">
                <div class="numero-estadistica"><?php echo count($opciones_gastronomicas); ?></div>
                <div class="etiqueta-estadistica">Opciones Gastronómicas</div>
            </div>
            <div class="estadistica-gastronomia">
                <div class="numero-estadistica">5</div>
                <div class="etiqueta-estadistica">Tipos de Establecimientos</div>
            </div>
            <div class="estadistica-gastronomia">
                <div class="numero-estadistica">7</div>
                <div class="etiqueta-estadistica">Paradas con Gastronomía</div>
            </div>
        </div>
    </div>
</section>

<!-- Tipos de Gastronomía -->
<section class="seccion-tipos-gastronomia">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Tipos de Establecimientos</h2>
        </div>
        <p class="subtitulo-seccion">Diferentes experiencias gastronómicas en todo el circuito</p>
        
        <div class="grid-tipos-gastronomia">
            <div class="tarjeta-tipo-gastronomia">
                <div class="icono-tipo">☕</div>
                <h3>Cafés Temáticos</h3>
                <p>Ambientes únicos con historias ferroviarias y productos artesanales.</p>
            </div>
            
            <div class="tarjeta-tipo-gastronomia">
                <div class="icono-tipo">🍴</div>
                <h3>Restaurantes</h3>
                <p>Comida tradicional santafesina en lugares con encanto histórico.</p>
            </div>
            
            <div class="tarjeta-tipo-gastronomia">
                <div class="icono-tipo">🍦</div>
                <h3>Heladerías</h3>
                <p>Helados artesanales con sabores regionales e ingredientes locales.</p>
            </div>
            
            <div class="tarjeta-tipo-gastronomia">
                <div class="icono-tipo">🥐</div>
                <h3>Panaderías</h3>
                <p>Productos de panadería tradicional y pastelería casera.</p>
            </div>
            
            <div class="tarjeta-tipo-gastronomia">
                <div class="icono-tipo">🛒</div>
                <h3>Productos Regionales</h3>
                <p>Dulces, conservas y productos típicos de la región.</p>
            </div>
        </div>
    </div>
</section>

<!-- Gastronomía por Parada -->
<section class="seccion-gastronomia-paradas">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Opciones por Parada</h2>
        </div>
        <p class="subtitulo-seccion">Descubrí qué podés disfrutar en cada punto del circuito</p>
        
        <?php if (!empty($gastronomia_por_parada)): ?>
            <div class="lista-gastronomia-paradas">
                <?php foreach ($gastronomia_por_parada as $parada_id => $datos_parada): ?>
                <div class="parada-gastronomica">
                    <div class="cabecera-parada-gastronomica">
                        <h3 class="titulo-parada">
                            <span class="numero-parada"><?php echo $datos_parada['parada_orden']; ?></span>
                            <?php echo htmlspecialchars($datos_parada['parada_nombre']); ?>
                        </h3>
                    </div>
                    
                    <div class="grid-opciones-gastronomicas">
                        <?php foreach ($datos_parada['opciones'] as $opcion): ?>
                        <article class="tarjeta tarjeta-gastronomica <?php echo $opcion['recomendado'] ? 'recomendado' : ''; ?>">
                            <div class="imagen-tarjeta">
                                <img src="<?php echo $opcion['imagen']; ?>" alt="<?php echo htmlspecialchars($opcion['nombre']); ?>">
                                <div class="overlay-imagen"></div>
                                <?php if ($opcion['recomendado']): ?>
                                <div class="badge-recomendado">⭐ Recomendado</div>
                                <?php endif; ?>
                                <div class="badge-tipo badge-<?php echo $opcion['tipo']; ?>">
                                    <?php 
                                    $tipos = [
                                        'restaurante' => '🍴 Restaurante',
                                        'cafe' => '☕ Café',
                                        'heladeria' => '🍦 Heladería',
                                        'panaderia' => '🥐 Panadería',
                                        'productos_regionales' => '🛒 Regionales'
                                    ];
                                    echo $tipos[$opcion['tipo']] ?? '🍽️ Gastronomía';
                                    ?>
                                </div>
                            </div>
                            
                            <div class="contenido-tarjeta">
                                <h4 class="titulo-establecimiento"><?php echo htmlspecialchars($opcion['nombre']); ?></h4>
                                <p class="descripcion-establecimiento"><?php echo htmlspecialchars($opcion['descripcion']); ?></p>
                                
                                <div class="info-establecimiento">
                                    <?php if ($opcion['direccion']): ?>
                                    <div class="info-item">
                                        <span class="icono-info">📍</span>
                                        <span class="texto-info"><?php echo htmlspecialchars($opcion['direccion']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($opcion['telefono']): ?>
                                    <div class="info-item">
                                        <span class="icono-info">📞</span>
                                        <span class="texto-info"><?php echo htmlspecialchars($opcion['telefono']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($opcion['horario']): ?>
                                    <div class="info-item">
                                        <span class="icono-info">🕒</span>
                                        <span class="texto-info"><?php echo htmlspecialchars($opcion['horario']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="especialidades">
                                    <h5>Especialidades:</h5>
                                    <div class="lista-especialidades">
                                        <!-- Las especialidades se podrían cargar desde la base de datos -->
                                        <span class="especialidad">Alfajores Santafesinos</span>
                                        <span class="especialidad">Dulce de Leche</span>
                                        <span class="especialidad">Café de Especialidad</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="estado-vacio-gastronomia">
                <div class="icono-estado">🍽️</div>
                <h3>No hay opciones gastronómicas disponibles</h3>
                <p>Próximamente agregaremos más establecimientos al circuito.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Recomendaciones del Chef -->
<section class="seccion-recomendaciones">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Recomendaciones del Chef</h2>
        </div>
        <p class="subtitulo-seccion">Los imprescindibles que no te podés perder</p>
        
        <div class="grid-recomendaciones">
            <div class="tarjeta-recomendacion">
                <div class="icono-recomendacion">⭐</div>
                <h3>Alfajores Santafesinos</h3>
                <p>No te vayas sin probar los auténticos alfajores de Santa Fe, con dulce de leche artesanal.</p>
                <div class="lugar-recomendacion">
                    <strong>Dónde:</strong> Dulces del Alvear
                </div>
            </div>
            
            <div class="tarjeta-recomendacion">
                <div class="icono-recomendacion">⭐</div>
                <h3>Café Ferroviario</h3>
                <p>El blend especial de la Estación Belgrano, tostado artesanalmente.</p>
                <div class="lugar-recomendacion">
                    <strong>Dónde:</strong> La Estación Café
                </div>
            </div>
            
            <div class="tarjeta-recomendacion">
                <div class="icono-recomendacion">⭐</div>
                <h3>Helado de Vainilla</h3>
                <p>Helado artesanal con vainas de vainilla natural, cremoso y auténtico.</p>
                <div class="lugar-recomendacion">
                    <strong>Dónde:</strong> Heladería Viajera
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mapa Gastronómico -->
<section class="seccion-mapa-gastronomico">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Mapa Gastronómico</h2>
        </div>
        <p class="subtitulo-seccion">Ubicación de todos los establecimientos en el circuito</p>
        
        <div class="contenedor-mapa-gastronomico">
            <div id="mapa-gastronomico" class="mapa-interactivo-grande">
                <div class="placeholder-mapa">
                    <div class="contenido-placeholder">
                        <div class="icono-placeholder">🍽️</div>
                        <h3>Mapa Gastronómico</h3>
                        <p>Cargando ubicaciones de establecimientos...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Datos para el mapa gastronómico
const datosGastronomia = {
    opciones: <?php echo json_encode($opciones_gastronomicas); ?>,
    paradas: <?php echo json_encode($gastronomia_por_parada); ?>
};

// Inicializar mapa gastronómico
document.addEventListener('DOMContentLoaded', function() {
    if (typeof inicializarMapaGastronomico === 'function') {
        inicializarMapaGastronomico(datosGastronomia);
    }
});
</script>
