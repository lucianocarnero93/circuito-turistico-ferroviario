<?php
require_once '../configuracion/config-real.php';

$page_title = "Juegos - Ruta Rieles & Flores";
$meta_description = "Juegos interactivos del circuito";
$current_page = 'juegos';

require_once '../includes/header-completo.php';
?>
<?php
/**
 * Página: Juegos Interactivos - Ruta Rieles & Flores
 * Sistema de juegos educativos para niños
 */

// Obtener parámetros
$parada_id = $_GET['parada'] ?? null;
$juego_id = $_GET['juego'] ?? null;

// Obtener juegos según filtros
try {
    if ($juego_id) {
        // Juego específico
        $consulta = "
            SELECT j.*, p.nombre as parada_nombre, p.icono as parada_icono
            FROM juegos j 
            LEFT JOIN paradas p ON j.parada_id = p.id 
            WHERE j.id = ? AND j.activo = TRUE
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute([$juego_id]);
        $juego_actual = $declaracion->fetch();
        $juegos = [];
        
    } else if ($parada_id) {
        // Juegos de una parada específica
        $consulta = "
            SELECT j.*, p.nombre as parada_nombre, p.icono as parada_icono
            FROM juegos j 
            LEFT JOIN paradas p ON j.parada_id = p.id 
            WHERE j.parada_id = ? AND j.activo = TRUE 
            ORDER BY j.orden ASC
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute([$parada_id]);
        $juegos = $declaracion->fetchAll();
        $juego_actual = null;
        
        // Obtener info de la parada
        $consulta_parada = "SELECT nombre, descripcion_corta FROM paradas WHERE id = ?";
        $declaracion_parada = $conexion->prepare($consulta_parada);
        $declaracion_parada->execute([$parada_id]);
        $parada_info = $declaracion_parada->fetch();
        
    } else {
        // Todos los juegos
        $consulta = "
            SELECT j.*, p.nombre as parada_nombre, p.icono as parada_icono
            FROM juegos j 
            LEFT JOIN paradas p ON j.parada_id = p.id 
            WHERE j.activo = TRUE 
            ORDER BY p.orden ASC, j.orden ASC
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute();
        $juegos = $declaracion->fetchAll();
        $juego_actual = null;
        $parada_info = null;
    }
    
    // Contar juegos por tipo
    $contador_tipos = [
        'memoria' => 0,
        'trivia' => 0,
        'busqueda' => 0,
        'rompecabezas' => 0
    ];
    
    foreach ($juegos as $juego) {
        if (isset($contador_tipos[$juego['tipo']])) {
            $contador_tipos[$juego['tipo']]++;
        }
    }
    
} catch (PDOException $e) {
    error_log("Error al cargar juegos: " . $e->getMessage());
    $juegos = [];
    $juego_actual = null;
    $parada_info = null;
    $contador_tipos = [
        'memoria' => 0,
        'trivia' => 0,
        'busqueda' => 0,
        'rompecabezas' => 0
    ];
}
?>

<!-- Hero Section de Juegos -->
<section class="hero-juegos">
    <div class="fondo-hero">
        <div class="overlay-hero"></div>
    </div>
    <div class="contenido-hero">
        <h1 class="titulo-hero">
            <?php if ($juego_actual): ?>
                <?php echo htmlspecialchars($juego_actual['nombre']); ?>
            <?php elseif ($parada_info): ?>
                Juegos: <?php echo htmlspecialchars($parada_info['nombre']); ?>
            <?php else: ?>
                Juegos Interactivos
            <?php endif; ?>
        </h1>
        <p class="descripcion-hero">
            <?php if ($juego_actual): ?>
                <?php echo htmlspecialchars($juego_actual['descripcion']); ?>
            <?php elseif ($parada_info): ?>
                <?php echo htmlspecialchars($parada_info['descripcion_corta']); ?>
            <?php else: ?>
                Divertidos juegos educativos para aprender sobre la historia y naturaleza de Santa Fe. 
                ¡Perfectos para los más pequeños!
            <?php endif; ?>
        </p>
        
        <?php if (!$juego_actual && !$parada_id): ?>
        <div class="estadisticas-juegos">
            <div class="estadistica-juego">
                <div class="numero-estadistica"><?php echo count($juegos); ?></div>
                <div class="etiqueta-estadistica">Juegos Disponibles</div>
            </div>
            <div class="estadistica-juego">
                <div class="numero-estadistica">4</div>
                <div class="etiqueta-estadistica">Tipos de Juegos</div>
            </div>
            <div class="estadistica-juego">
                <div class="numero-estadistica">7</div>
                <div class="etiqueta-estadistica">Paradas con Juegos</div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Navegación de Juegos -->
<?php if ($juego_actual || $parada_id): ?>
<section class="seccion-navegacion-juegos">
    <div class="contenedor">
        <nav class="navegacion-juegos">
            <a href="<?php echo URL_SITIO; ?>/juegos" class="boton boton-contorno boton-pequeno">
                <i class="fas fa-arrow-left"></i>
                Volver a Todos los Juegos
            </a>
            
            <?php if ($parada_info): ?>
            <a href="<?php echo URL_SITIO; ?>/paradas" class="boton boton-secundario boton-pequeno">
                <i class="fas fa-map-marker-alt"></i>
                Ver Parada Completa
            </a>
            <?php endif; ?>
        </nav>
    </div>
</section>
<?php endif; ?>

<!-- Juego Actual -->
<?php if ($juego_actual): ?>
<section class="seccion-juego-actual">
    <div class="contenedor">
        <div class="cabecera-juego">
            <div class="info-juego">
                <div class="badge-parada">
                    <span class="icono-parada"><?php echo $juego_actual['parada_icono']; ?></span>
                    <?php echo htmlspecialchars($juego_actual['parada_nombre']); ?>
                </div>
                <h2><?php echo htmlspecialchars($juego_actual['nombre']); ?></h2>
                <p class="descripcion-juego"><?php echo htmlspecialchars($juego_actual['descripcion']); ?></p>
            </div>
            <div class="meta-juego">
                <div class="dificultad">
                    <span class="etiqueta">Dificultad:</span>
                    <span class="valor"><?php echo ucfirst($juego_actual['datos_juego']['dificultad'] ?? 'media'); ?></span>
                </div>
                <div class="duracion">
                    <span class="etiqueta">Duración:</span>
                    <span class="valor"><?php echo $juego_actual['datos_juego']['duracion_estimada'] ?? '5-10 min'; ?></span>
                </div>
            </div>
        </div>
        
        <div class="contenedor-juego">
            <div id="juego-container" class="juego-principal">
                <!-- El juego se carga aquí dinámicamente -->
                <div class="estado-carga-juego">
                    <div class="animacion-carga"></div>
                    <p>Cargando juego...</p>
                </div>
            </div>
            
            <div class="panel-juego">
                <div class="estadisticas-jugador">
                    <h3>Tu Progreso</h3>
                    <div class="puntaje-actual">
                        <span class="etiqueta">Puntaje:</span>
                        <span class="valor" id="puntaje-actual">0</span>
                    </div>
                    <div class="tiempo-restante">
                        <span class="etiqueta">Tiempo:</span>
                        <span class="valor" id="tiempo-restante">--:--</span>
                    </div>
                </div>
                
                <div class="controles-juego">
                    <button class="boton boton-primario" id="btn-iniciar-juego">
                        <i class="fas fa-play"></i>
                        Iniciar Juego
                    </button>
                    <button class="boton boton-contorno" id="btn-reiniciar-juego" disabled>
                        <i class="fas fa-redo"></i>
                        Reiniciar
                    </button>
                    <button class="boton boton-secundario" id="btn-instrucciones">
                        <i class="fas fa-info-circle"></i>
                        Instrucciones
                    </button>
                </div>
                
                <div class="logros-juego">
                    <h3>Logros</h3>
                    <div class="lista-logros">
                        <div class="logro" data-logro="primera-partida">
                            <span class="icono-logro">🎮</span>
                            <span class="texto-logro">Primera partida</span>
                            <span class="estado-logro">🔒</span>
                        </div>
                        <div class="logro" data-logro="puntaje-alto">
                            <span class="icono-logro">⭐</span>
                            <span class="texto-logro">Puntaje alto</span>
                            <span class="estado-logro">🔒</span>
                        </div>
                        <div class="logro" data-logro="completado-rapido">
                            <span class="icono-logro">⚡</span>
                            <span class="texto-logro">Completado rápido</span>
                            <span class="estado-logro">🔒</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php else: ?>

<!-- Lista de Juegos -->
<section class="seccion-lista-juegos">
    <div class="contenedor">
        <?php if ($parada_info): ?>
        <div class="cabecera-parada">
            <div class="info-parada">
                <div class="icono-parada-grande"><?php echo $parada_info['icono'] ?? '📍'; ?></div>
                <div>
                    <h2>Juegos de <?php echo htmlspecialchars($parada_info['nombre']); ?></h2>
                    <p class="descripcion-parada"><?php echo htmlspecialchars($parada_info['descripcion_corta']); ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($juegos)): ?>
            <div class="grid-juegos">
                <?php foreach ($juegos as $juego): ?>
                <article class="tarjeta tarjeta-juego" data-tipo="<?php echo $juego['tipo']; ?>">
                    <div class="cabecera-juego-tarjeta">
                        <div class="icono-tipo-juego <?php echo $juego['tipo']; ?>">
                            <?php 
                            $iconos_tipo = [
                                'memoria' => '🧠',
                                'trivia' => '❓',
                                'busqueda' => '🔍',
                                'rompecabezas' => '🧩'
                            ];
                            echo $iconos_tipo[$juego['tipo']] ?? '🎮';
                            ?>
                        </div>
                        <div class="info-parada-juego">
                            <span class="icono-parada"><?php echo $juego['parada_icono']; ?></span>
                            <span class="nombre-parada"><?php echo htmlspecialchars($juego['parada_nombre']); ?></span>
                        </div>
                    </div>
                    
                    <div class="contenido-tarjeta">
                        <h3 class="titulo-juego"><?php echo htmlspecialchars($juego['nombre']); ?></h3>
                        <p class="descripcion-juego"><?php echo htmlspecialchars($juego['descripcion']); ?></p>
                        
                        <div class="meta-juego-tarjeta">
                            <div class="dificultad-juego">
                                <span class="etiqueta">Dificultad:</span>
                                <span class="nivel <?php echo $juego['datos_juego']['dificultad'] ?? 'media'; ?>">
                                    <?php echo ucfirst($juego['datos_juego']['dificultad'] ?? 'media'); ?>
                                </span>
                            </div>
                            <div class="duracion-juego">
                                <span class="etiqueta">Duración:</span>
                                <span class="tiempo"><?php echo $juego['datos_juego']['duracion_estimada'] ?? '5-10 min'; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pie-tarjeta">
                        <a href="<?php echo URL_SITIO; ?>/juegos?juego=<?php echo $juego['id']; ?>" 
                           class="boton boton-primario boton-pequeno ancho-completo">
                            <i class="fas fa-play"></i>
                            Jugar Ahora
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="estado-vacio-juegos">
                <div class="icono-estado">🎮</div>
                <h3>No hay juegos disponibles</h3>
                <p>
                    <?php if ($parada_id): ?>
                    Esta parada no tiene juegos asignados todavía.
                    <?php else: ?>
                    No hay juegos disponibles en este momento.
                    <?php endif; ?>
                </p>
                <a href="<?php echo URL_SITIO; ?>/juegos" class="boton boton-primario">
                    Ver Todos los Juegos
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Tipos de Juegos -->
<?php if (!$parada_id): ?>
<section class="seccion-tipos-juegos">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Tipos de Juegos</h2>
        </div>
        <p class="subtitulo-seccion">Diferentes estilos de juegos para todos los gustos</p>
        
        <div class="grid-tipos-juegos">
            <div class="tarjeta-tipo-juego">
                <div class="icono-tipo grande memoria">🧠</div>
                <h3>Juegos de Memoria</h3>
                <p>Encontrá las parejas y ejercitá tu memoria mientras aprendés sobre Santa Fe.</p>
                <div class="contador-tipo"><?php echo $contador_tipos['memoria']; ?> juegos</div>
            </div>
            
            <div class="tarjeta-tipo-juego">
                <div class="icono-tipo grande trivia">❓</div>
                <h3>Trivia y Preguntas</h3>
                <p>Respondé preguntas sobre historia, naturaleza y cultura de nuestra ciudad.</p>
                <div class="contador-tipo"><?php echo $contador_tipos['trivia']; ?> juegos</div>
            </div>
            
            <div class="tarjeta-tipo-juego">
                <div class="icono-tipo grande busqueda">🔍</div>
                <h3>Búsqueda y Encuentra</h3>
                <p>Encontrá objetos escondidos y elementos especiales en cada parada.</p>
                <div class="contador-tipo"><?php echo $contador_tipos['busqueda']; ?> juegos</div>
            </div>
            
            <div class="tarjeta-tipo-juego">
                <div class="icono-tipo grande rompecabezas">🧩</div>
                <h3>Rompecabezas</h3>
                <p>Armá puzzles con imágenes históricas y paisajes de los barrios.</p>
                <div class="contador-tipo"><?php echo $contador_tipos['rompecabezas']; ?> juegos</div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>

<!-- Scripts de Juegos -->
<script>
// Datos del juego actual
<?php if ($juego_actual): ?>
const juegoActual = <?php echo json_encode($juego_actual); ?>;
<?php else: ?>
const juegoActual = null;
<?php endif; ?>

// Sistema de juegos
class SistemaJuegos {
    constructor() {
        this.puntaje = 0;
        this.tiempoRestante = 0;
        this.temporizador = null;
        this.juegoActivo = false;
        this.init();
    }

    init() {
        if (juegoActual) {
            this.cargarJuego(juegoActual);
            this.configurarControles();
        }
    }

    cargarJuego(juego) {
        const contenedor = document.getElementById('juego-container');
        
        // Mostrar loader
        contenedor.innerHTML = `
            <div class="estado-carga-juego">
                <div class="animacion-carga"></div>
                <p>Cargando ${juego.nombre}...</p>
            </div>
        `;

        // Simular carga del juego
        setTimeout(() => {
            this.inicializarJuego(juego);
        }, 2000);
    }

    inicializarJuego(juego) {
        const contenedor = document.getElementById('juego-container');
        const tipo = juego.tipo;
        
        // Cargar juego según el tipo
        switch(tipo) {
            case 'memoria':
                this.cargarJuegoMemoria(juego);
                break;
            case 'trivia':
                this.cargarJuegoTrivia(juego);
                break;
            case 'busqueda':
                this.cargarJuegoBusqueda(juego);
                break;
            case 'rompecabezas':
                this.cargarJuegoRompecabezas(juego);
                break;
            default:
                this.mostrarError('Tipo de juego no soportado');
        }
    }

    cargarJuegoMemoria(juego) {
        const contenedor = document.getElementById('juego-container');
        const datos = juego.datos_juego || {};
        
        contenedor.innerHTML = `
            <div class="juego-memoria">
                <div class="cabecera-juego-memoria">
                    <h3>Memoria Ferroviaria</h3>
                    <p>Encontrá las parejas relacionadas con el ferrocarril</p>
                </div>
                <div class="tablero-memoria" id="tablero-memoria">
                    <!-- Las cartas se generan dinámicamente -->
                </div>
                <div class="contadores-memoria">
                    <div class="contador">Pares encontrados: <span id="pares-encontrados">0</span>/8</div>
                    <div class="contador">Intentos: <span id="intentos-memoria">0</span></div>
                </div>
            </div>
        `;

        // Aquí iría la lógica completa del juego de memoria
        console.log('Inicializando juego de memoria:', juego);
    }

    cargarJuegoTrivia(juego) {
        const contenedor = document.getElementById('juego-container');
        
        contenedor.innerHTML = `
            <div class="juego-trivia">
                <div class="cabecera-trivia">
                    <h3>Trivia Histórica</h3>
                    <p>Respondé preguntas sobre la historia de Santa Fe</p>
                </div>
                <div class="pregunta-actual" id="pregunta-actual">
                    <div class="texto-pregunta">¿En qué año se inauguró la Estación Belgrano?</div>
                    <div class="opciones-trivia" id="opciones-trivia">
                        <!-- Opciones se generan dinámicamente -->
                    </div>
                </div>
                <div class="progreso-trivia">
                    <div class="barra-progreso">
                        <div class="progreso" style="width: 0%"></div>
                    </div>
                    <div class="contador-preguntas">Pregunta <span id="pregunta-actual-num">1</span>/10</div>
                </div>
            </div>
        `;

        console.log('Inicializando juego de trivia:', juego);
    }

    configurarControles() {
        document.getElementById('btn-iniciar-juego').addEventListener('click', () => {
            this.iniciarJuego();
        });

        document.getElementById('btn-reiniciar-juego').addEventListener('click', () => {
            this.reiniciarJuego();
        });

        document.getElementById('btn-instrucciones').addEventListener('click', () => {
            this.mostrarInstrucciones();
        });
    }

    iniciarJuego() {
        this.juegoActivo = true;
        this.puntaje = 0;
        this.tiempoRestante = 120; // 2 minutos
        
        document.getElementById('btn-iniciar-juego').disabled = true;
        document.getElementById('btn-reiniciar-juego').disabled = false;
        
        this.actualizarUI();
        this.iniciarTemporizador();
    }

    reiniciarJuego() {
        this.detenerTemporizador();
        this.juegoActivo = false;
        
        document.getElementById('btn-iniciar-juego').disabled = false;
        document.getElementById('btn-reiniciar-juego').disabled = true;
        
        this.puntaje = 0;
        this.tiempoRestante = 0;
        this.actualizarUI();
        
        // Recargar juego
        this.cargarJuego(juegoActual);
    }

    iniciarTemporizador() {
        this.temporizador = setInterval(() => {
            this.tiempoRestante--;
            this.actualizarUI();
            
            if (this.tiempoRestante <= 0) {
                this.finalizarJuego();
            }
        }, 1000);
    }

    detenerTemporizador() {
        if (this.temporizador) {
            clearInterval(this.temporizador);
            this.temporizador = null;
        }
    }

    actualizarUI() {
        document.getElementById('puntaje-actual').textContent = this.puntaje;
        
        const minutos = Math.floor(this.tiempoRestante / 60);
        const segundos = this.tiempoRestante % 60;
        document.getElementById('tiempo-restante').textContent = 
            `${minutos.toString().padStart(2, '0')}:${segundos.toString().padStart(2, '0')}`;
    }

    finalizarJuego() {
        this.detenerTemporizador();
        this.juegoActivo = false;
        
        alert(`¡Juego terminado!\nPuntaje final: ${this.puntaje}`);
        
        document.getElementById('btn-iniciar-juego').disabled = false;
        document.getElementById('btn-reiniciar-juego').disabled = true;
    }

    mostrarInstrucciones() {
        const instrucciones = juegoActual?.datos_juego?.instrucciones || 
                            "Encontrá las parejas haciendo clic en las cartas. ¡Tenés 2 minutos para conseguir el mayor puntaje posible!";
        
        alert(instrucciones);
    }

    mostrarError(mensaje) {
        const contenedor = document.getElementById('juego-container');
        contenedor.innerHTML = `
            <div class="error-juego">
                <div class="icono-error">⚠️</div>
                <h3>Error al cargar el juego</h3>
                <p>${mensaje}</p>
                <button class="boton boton-primario" onclick="location.reload()">
                    Reintentar
                </button>
            </div>
        `;
    }
}

// Inicializar sistema de juegos cuando haya un juego activo
document.addEventListener('DOMContentLoaded', function() {
    if (juegoActual) {
        new SistemaJuegos();
    }
});
</script>
