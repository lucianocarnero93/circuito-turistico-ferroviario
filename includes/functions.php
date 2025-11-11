<?php
/**
 * Funciones Auxiliares - Ruta Rieles & Flores
 * Funciones reutilizables para toda la aplicación
 */

// =============================================
// FUNCIONES DE SEGURIDAD
// =============================================

/**
 * Generar token CSRF para formularios
 */
function generarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function verificarTokenCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitizar datos de entrada
 */
function limpiarDatos($dato) {
    if (is_array($dato)) {
        return array_map('limpiarDatos', $dato);
    }
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

/**
 * Validar email
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validar teléfono argentino
 */
function validarTelefono($telefono) {
    // Eliminar espacios y guiones
    $telefono = preg_replace('/[-\s]/', '', $telefono);
    return preg_match('/^[0-9]{10,11}$/', $telefono);
}

/**
 * Validar nombre (solo letras y espacios)
 */
function validarNombre($nombre) {
    return preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]{2,50}$/', $nombre);
}

// =============================================
// FUNCIONES DE FORMATEO
// =============================================

/**
 * Formatear precio en pesos argentinos
 */
function formatearPrecio($precio) {
    return '$ ' . number_format($precio, 0, ',', '.');
}

/**
 * Formatear duración en minutos a formato legible
 */
function formatearDuracion($minutos) {
    if ($minutos < 60) {
        return $minutos . ' min';
    } else {
        $horas = floor($minutos / 60);
        $minutos_restantes = $minutos % 60;
        
        if ($minutos_restantes == 0) {
            return $horas . ' h';
        } else {
            return $horas . ' h ' . $minutos_restantes . ' min';
        }
    }
}

/**
 * Formatear fecha en español
 */
function formatearFecha($fecha, $formato = 'completo') {
    $meses = [
        'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];
    
    $dias_semana = [
        'Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'
    ];
    
    $fecha_obj = new DateTime($fecha);
    $mes = $meses[$fecha_obj->format('n') - 1];
    $dia_semana = $dias_semana[$fecha_obj->format('w')];
    
    switch ($formato) {
        case 'completo':
            return $dia_semana . ' ' . $fecha_obj->format('d') . ' de ' . $mes . ' de ' . $fecha_obj->format('Y');
        case 'corto':
            return $fecha_obj->format('d/m/Y');
        case 'hora':
            return $fecha_obj->format('H:i');
        case 'dia-mes':
            return $fecha_obj->format('d') . ' de ' . $mes;
        default:
            return $fecha_obj->format('d/m/Y \a \l\a\s H:i');
    }
}

/**
 * Formatear número con separadores de miles
 */
function formatearNumero($numero) {
    return number_format($numero, 0, ',', '.');
}

// =============================================
// FUNCIONES DE LA APLICACIÓN
// =============================================

/**
 * Obtener paradas destacadas
 */
function obtenerParadasDestacadas($limite = 3) {
    global $conexion;
    
    try {
        $consulta = "
            SELECT id, nombre, descripcion_corta, imagen, icono, destacada, 
                   tipo_actividad, tiempo_estimado, distancia
            FROM paradas 
            WHERE destacada = 1 AND activa = 1
            ORDER BY orden ASC 
            LIMIT ?
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute([$limite]);
        return $declaracion->fetchAll();
    } catch (PDOException $e) {
        error_log("Error al obtener paradas destacadas: " . $e->getMessage());
        return [];
    }
}

/**
 * Obtener todas las paradas activas
 */
function obtenerTodasLasParadas() {
    global $conexion;
    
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
        return $declaracion->fetchAll();
    } catch (PDOException $e) {
        error_log("Error al obtener todas las paradas: " . $e->getMessage());
        return [];
    }
}

/**
 * Obtener parada por ID
 */
function obtenerParadaPorId($id) {
    global $conexion;
    
    try {
        $consulta = "
            SELECT p.*, 
                   COUNT(DISTINCT j.id) as cantidad_juegos,
                   COUNT(DISTINCT g.id) as cantidad_gastronomia
            FROM paradas p
            LEFT JOIN juegos j ON p.id = j.parada_id AND j.activo = TRUE
            LEFT JOIN gastronomia g ON p.id = g.parada_id AND g.activo = TRUE
            WHERE p.id = ? AND p.activa = TRUE
            GROUP BY p.id
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute([$id]);
        return $declaracion->fetch();
    } catch (PDOException $e) {
        error_log("Error al obtener parada: " . $e->getMessage());
        return null;
    }
}

/**
 * Obtener próximo tour disponible
 */
function obtenerProximoTour() {
    global $conexion;
    
    try {
        $consulta = "
            SELECT t.*, 
                   (t.cupos_totales - COUNT(r.id)) as cupos_reales
            FROM tours t
            LEFT JOIN reservas r ON t.id = r.tour_id AND r.estado = 'confirmada'
            WHERE t.fecha >= CURDATE() 
              AND t.estado = 'disponible'
            GROUP BY t.id
            HAVING cupos_reales > 0
            ORDER BY t.fecha ASC, t.hora ASC 
            LIMIT 1
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute();
        return $declaracion->fetch();
    } catch (PDOException $e) {
        error_log("Error al obtener próximo tour: " . $e->getMessage());
        return null;
    }
}

/**
 * Obtener todos los tours disponibles
 */
function obtenerToursDisponibles() {
    global $conexion;
    
    try {
        $consulta = "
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
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute();
        return $declaracion->fetchAll();
    } catch (PDOException $e) {
        error_log("Error al obtener tours disponibles: " . $e->getMessage());
        return [];
    }
}

/**
 * Calcular cupos disponibles para un tour
 */
function calcularCuposDisponibles($tour_id) {
    global $conexion;
    
    try {
        $consulta = "
            SELECT t.cupos_totales - COUNT(r.id) as cupos_disponibles
            FROM tours t
            LEFT JOIN reservas r ON t.id = r.tour_id AND r.estado = 'confirmada'
            WHERE t.id = ?
            GROUP BY t.id
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute([$tour_id]);
        $resultado = $declaracion->fetch();
        
        return $resultado ? $resultado['cupos_disponibles'] : 0;
    } catch (PDOException $e) {
        error_log("Error al calcular cupos: " . $e->getMessage());
        return 0;
    }
}

/**
 * Generar código de reserva único
 */
function generarCodigoReserva() {
    $fecha = date('ym');
    $random = strtoupper(substr(uniqid(), -6));
    return 'RRF' . $fecha . $random;
}

/**
 * Obtener juegos por parada
 */
function obtenerJuegosPorParada($parada_id) {
    global $conexion;
    
    try {
        $consulta = "
            SELECT j.*, p.nombre as parada_nombre, p.icono as parada_icono
            FROM juegos j 
            LEFT JOIN paradas p ON j.parada_id = p.id 
            WHERE j.parada_id = ? AND j.activo = TRUE 
            ORDER BY j.orden ASC
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute([$parada_id]);
        return $declaracion->fetchAll();
    } catch (PDOException $e) {
        error_log("Error al obtener juegos: " . $e->getMessage());
        return [];
    }
}

/**
 * Obtener todas las opciones gastronómicas
 */
function obtenerOpcionesGastronomicas() {
    global $conexion;
    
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
        return $declaracion->fetchAll();
    } catch (PDOException $e) {
        error_log("Error al obtener opciones gastronómicas: " . $e->getMessage());
        return [];
    }
}

// =============================================
// FUNCIONES DE RESERVAS Y CONTACTO
// =============================================

/**
 * Procesar reserva del circuito
 */
function procesarReserva($datos) {
    global $conexion;
    
    try {
        // Validar token CSRF
        if (!verificarTokenCSRF($datos['csrf_token'] ?? '')) {
            return ['exito' => false, 'error' => 'Token de seguridad inválido'];
        }
        
        // Validar datos requeridos
        $campos_requeridos = ['tour_id', 'nombre', 'email', 'telefono', 'cantidad_adultos'];
        foreach ($campos_requeridos as $campo) {
            if (empty($datos[$campo])) {
                return ['exito' => false, 'error' => 'Faltan campos requeridos'];
            }
        }
        
        // Validar email
        if (!validarEmail($datos['email'])) {
            return ['exito' => false, 'error' => 'Email inválido'];
        }
        
        // Validar teléfono
        if (!validarTelefono($datos['telefono'])) {
            return ['exito' => false, 'error' => 'Teléfono inválido. Formato: 10-11 dígitos'];
        }
        
        // Validar nombre
        if (!validarNombre($datos['nombre'])) {
            return ['exito' => false, 'error' => 'Nombre inválido. Solo letras y espacios'];
        }
        
        // Verificar disponibilidad del tour
        $tour_id = intval($datos['tour_id']);
        $cantidad_adultos = intval($datos['cantidad_adultos']);
        $cantidad_ninos = intval($datos['cantidad_ninos'] ?? 0);
        $total_personas = $cantidad_adultos + $cantidad_ninos;
        
        if ($total_personas <= 0) {
            return ['exito' => false, 'error' => 'Debe haber al menos un participante'];
        }
        
        if ($total_personas > MAXIMO_PERSONAS_POR_TOUR) {
            return ['exito' => false, 'error' => 'Máximo ' . MAXIMO_PERSONAS_POR_TOUR . ' personas por reserva'];
        }
        
        $cupos_disponibles = calcularCuposDisponibles($tour_id);
        
        if ($cupos_disponibles < $total_personas) {
            return ['exito' => false, 'error' => 'No hay cupos disponibles para esta fecha. Cupos restantes: ' . $cupos_disponibles];
        }
        
        // Calcular precio total
        $precio_adulto = PRECIO_ADULTO;
        $precio_nino = PRECIO_NINO;
        $precio_total = ($cantidad_adultos * $precio_adulto) + ($cantidad_ninos * $precio_nino);
        
        // Aplicar descuento familiar
        if ($cantidad_adultos >= 2 && $cantidad_ninos >= 2) {
            $precio_total = min(PRECIO_FAMILIA, $precio_total);
        }
        
        // Generar código de reserva
        $codigo_reserva = generarCodigoReserva();
        
        // Insertar reserva
        $consulta_reserva = "
            INSERT INTO reservas (
                codigo_reserva, tour_id, nombre_contacto, email_contacto, 
                telefono_contacto, cantidad_adultos, cantidad_ninos, total_personas,
                precio_total, estado, token_confirmacion, ip_cliente, user_agent,
                comentarios
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmada', ?, ?, ?, ?)
        ";
        
        $token_confirmacion = bin2hex(random_bytes(16));
        $ip_cliente = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';
        $comentarios = limpiarDatos($datos['comentarios'] ?? '');
        
        $declaracion_reserva = $conexion->prepare($consulta_reserva);
        $declaracion_reserva->execute([
            $codigo_reserva,
            $tour_id,
            limpiarDatos($datos['nombre']),
            limpiarDatos($datos['email']),
            limpiarDatos($datos['telefono']),
            $cantidad_adultos,
            $cantidad_ninos,
            $total_personas,
            $precio_total,
            $token_confirmacion,
            $ip_cliente,
            $user_agent,
            $comentarios
        ]);
        
        // Actualizar cupos del tour
        actualizarCuposTour($tour_id);
        
        // Enviar email de confirmación (implementar después)
        // enviarEmailConfirmacionReserva($datos['email'], $codigo_reserva, $datos);
        
        return [
            'exito' => true,
            'codigo_reserva' => $codigo_reserva,
            'mensaje' => 'Reserva confirmada exitosamente'
        ];
        
    } catch (PDOException $e) {
        error_log("Error al procesar reserva: " . $e->getMessage());
        return ['exito' => false, 'error' => 'Error interno del sistema. Por favor, intentá nuevamente.'];
    }
}

/**
 * Actualizar cupos disponibles de un tour
 */
function actualizarCuposTour($tour_id) {
    global $conexion;
    
    try {
        $consulta = "
            UPDATE tours 
            SET cupos_disponibles = (
                SELECT cupos_totales - COUNT(*) 
                FROM reservas 
                WHERE tour_id = ? AND estado = 'confirmada'
            )
            WHERE id = ?
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute([$tour_id, $tour_id]);
        
        // Marcar como completo si no hay cupos
        $consulta_completo = "
            UPDATE tours 
            SET estado = 'completo' 
            WHERE id = ? AND cupos_disponibles <= 0
        ";
        $declaracion_completo = $conexion->prepare($consulta_completo);
        $declaracion_completo->execute([$tour_id]);
        
        return true;
    } catch (PDOException $e) {
        error_log("Error al actualizar cupos: " . $e->getMessage());
        return false;
    }
}

/**
 * Procesar formulario de contacto
 */
function procesarContacto($datos) {
    global $conexion;
    
    try {
        // Validar token CSRF
        if (!verificarTokenCSRF($datos['csrf_token'] ?? '')) {
            return ['exito' => false, 'error' => 'Token de seguridad inválido'];
        }
        
        // Validar datos requeridos
        $campos_requeridos = ['nombre_contacto', 'email_contacto', 'asunto', 'mensaje'];
        foreach ($campos_requeridos as $campo) {
            if (empty($datos[$campo])) {
                return ['exito' => false, 'error' => 'Faltan campos requeridos'];
            }
        }
        
        // Validar email
        if (!validarEmail($datos['email_contacto'])) {
            return ['exito' => false, 'error' => 'Email inválido'];
        }
        
        // Validar nombre
        if (!validarNombre($datos['nombre_contacto'])) {
            return ['exito' => false, 'error' => 'Nombre inválido. Solo letras y espacios'];
        }
        
        // Guardar mensaje en base de datos
        $consulta_contacto = "
            INSERT INTO mensajes_contacto (
                nombre, email, telefono, asunto, mensaje, ip_cliente, user_agent
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ";
        
        $ip_cliente = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';
        
        $declaracion_contacto = $conexion->prepare($consulta_contacto);
        $declaracion_contacto->execute([
            limpiarDatos($datos['nombre_contacto']),
            limpiarDatos($datos['email_contacto']),
            limpiarDatos($datos['telefono_contacto'] ?? ''),
            limpiarDatos($datos['asunto']),
            limpiarDatos($datos['mensaje']),
            $ip_cliente,
            $user_agent
        ]);
        
        // Enviar email al administrador (implementar después)
        // enviarEmailContacto($datos);
        
        return [
            'exito' => true, 
            'mensaje' => 'Mensaje enviado correctamente. Te responderemos a la brevedad.'
        ];
        
    } catch (PDOException $e) {
        error_log("Error al procesar contacto: " . $e->getMessage());
        return ['exito' => false, 'error' => 'Error interno del sistema. Por favor, intentá nuevamente.'];
    }
}

/**
 * Obtener reserva por código
 */
function obtenerReservaPorCodigo($codigo_reserva) {
    global $conexion;
    
    try {
        $consulta = "
            SELECT r.*, t.fecha, t.hora, t.guia_asignado
            FROM reservas r
            JOIN tours t ON r.tour_id = t.id
            WHERE r.codigo_reserva = ?
        ";
        $declaracion = $conexion->prepare($consulta);
        $declaracion->execute([$codigo_reserva]);
        return $declaracion->fetch();
    } catch (PDOException $e) {
        error_log("Error al obtener reserva: " . $e->getMessage());
        return null;
    }
}

// =============================================
// FUNCIONES DE REDIRECCIÓN Y MENSAJES
// =============================================

/**
 * Redireccionar a otra página
 */
function redireccionar($url, $codigo = 302) {
    if (!headers_sent()) {
        header("Location: $url", true, $codigo);
        exit;
    } else {
        echo "<script>window.location.href='$url';</script>";
        exit;
    }
}

/**
 * Establecer mensaje flash
 */
function establecerMensaje($texto, $tipo = 'exito') {
    $_SESSION['mensaje_flash'] = [
        'texto' => $texto,
        'tipo' => $tipo
    ];
}

/**
 * Mostrar mensaje flash
 */
function mostrarMensajeFlash() {
    if (isset($_SESSION['mensaje_flash'])) {
        $mensaje = $_SESSION['mensaje_flash'];
        unset($_SESSION['mensaje_flash']);
        
        $clases = [
            'exito' => 'mensaje-exito',
            'error' => 'mensaje-error',
            'advertencia' => 'mensaje-advertencia',
            'info' => 'mensaje-info'
        ];
        
        $clase = $clases[$mensaje['tipo']] ?? 'mensaje-info';
        
        return "
            <div class='mensaje-flash {$clase}'>
                <p>{$mensaje['texto']}</p>
            </div>
        ";
    }
    return '';
}

/**
 * Obtener URL absoluta
 */
function url($ruta = '') {
    return URL_SITIO . '/' . ltrim($ruta, '/');
}

/**
 * Verificar si es una petición AJAX
 */
function esAjax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

// =============================================
// FUNCIONES DE VALIDACIÓN AVANZADAS
// =============================================

/**
 * Validar y procesar imagen subida
 */
function procesarImagen($archivo, $directorio_destino) {
    // Verificar que sea una imagen
    $tipo_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $tipo_archivo = mime_content_type($archivo['tmp_name']);
    
    if (!in_array($tipo_archivo, $tipo_permitidos)) {
        return ['exito' => false, 'error' => 'Tipo de archivo no permitido'];
    }
    
    // Verificar tamaño (máximo 5MB)
    $tamaño_maximo = 5 * 1024 * 1024;
    if ($archivo['size'] > $tamaño_maximo) {
        return ['exito' => false, 'error' => 'La imagen es demasiado grande (máximo 5MB)'];
    }
    
    // Crear directorio si no existe
    if (!is_dir($directorio_destino)) {
        mkdir($directorio_destino, 0755, true);
    }
    
    // Generar nombre único
    $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
    $nombre_archivo = uniqid() . '.' . $extension;
    $ruta_completa = $directorio_destino . '/' . $nombre_archivo;
    
    // Mover archivo
    if (move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
        return ['exito' => true, 'ruta' => $ruta_completa, 'nombre' => $nombre_archivo];
    } else {
        return ['exito' => false, 'error' => 'Error al subir la imagen'];
    }
}

/**
 * Validar horario de tour
 */
function validarHorarioTour($fecha, $hora) {
    $horarios_permitidos = HORARIOS_DISPONIBLES;
    $fecha_tour = DateTime::createFromFormat('Y-m-d H:i', $fecha . ' ' . $hora);
    $hoy = new DateTime();
    
    // Verificar que la fecha sea futura
    if ($fecha_tour <= $hoy) {
        return false;
    }
    
    // Verificar que el horario esté permitido
    return in_array($hora, $horarios_permitidos);
}

// =============================================
// FUNCIONES DE ESTADÍSTICAS Y REPORTES
// =============================================

/**
 * Obtener estadísticas generales
 */
function obtenerEstadisticasGenerales() {
    global $conexion;
    
    try {
        $estadisticas = [];
        
        // Total de reservas confirmadas
        $consulta_reservas = "SELECT COUNT(*) as total FROM reservas WHERE estado = 'confirmada'";
        $estadisticas['total_reservas'] = $conexion->query($consulta_reservas)->fetchColumn();
        
        // Total de personas que han hecho el tour
        $consulta_personas = "SELECT SUM(total_personas) as total FROM reservas WHERE estado = 'confirmada'";
        $estadisticas['total_personas'] = $conexion->query($consulta_personas)->fetchColumn() ?: 0;
        
        // Tours del mes actual
        $consulta_tours_mes = "
            SELECT COUNT(*) as total 
            FROM tours 
            WHERE MONTH(fecha) = MONTH(CURDATE()) 
            AND YEAR(fecha) = YEAR(CURDATE())
        ";
        $estadisticas['tours_este_mes'] = $conexion->query($consulta_tours_mes)->fetchColumn();
        
        // Cupos ocupados este mes
        $consulta_cupos_mes = "
            SELECT SUM(r.total_personas) as total
            FROM reservas r
            JOIN tours t ON r.tour_id = t.id
            WHERE r.estado = 'confirmada'
            AND MONTH(t.fecha) = MONTH(CURDATE())
            AND YEAR(t.fecha) = YEAR(CURDATE())
        ";
        $estadisticas['cupos_ocupados_mes'] = $conexion->query($consulta_cupos_mes)->fetchColumn() ?: 0;
        
        return $estadisticas;
        
    } catch (PDOException $e) {
        error_log("Error al obtener estadísticas: " . $e->getMessage());
        return [];
    }
}

// =============================================
// FUNCIONES DE DEBUG (solo desarrollo)
// =============================================

/**
 * Función de debug
 */
function debug($dato, $detener = true) {
    if (ENTORNO === 'desarrollo' || isset($_GET['debug'])) {
        echo '<pre style="background: #f8f9fa; padding: 1rem; border: 1px solid #dee2e6; border-radius: 0.25rem; overflow: auto; margin: 1rem 0;">';
        print_r($dato);
        echo '</pre>';
        if ($detener) exit;
    }
}

/**
 * Log personalizado
 */
function logApp($mensaje, $tipo = 'INFO') {
    $fecha = date('Y-m-d H:i:s');
    $mensaje_log = "[{$fecha}] {$tipo}: {$mensaje}" . PHP_EOL;
    
    if (ENTORNO === 'desarrollo') {
        error_log($mensaje_log);
    } else {
        // En producción, guardar en archivo de log
        $archivo_log = RUTA_BASE . '/logs/app.log';
        if (!file_exists(dirname($archivo_log))) {
            mkdir(dirname($archivo_log), 0755, true);
        }
        file_put_contents($archivo_log, $mensaje_log, FILE_APPEND | LOCK_EX);
    }
}

/**
 * Medir tiempo de ejecución
 */
function medirTiempo($inicio, $mensaje = '') {
    $fin = microtime(true);
    $tiempo = round(($fin - $inicio) * 1000, 2);
    logApp("{$mensaje} - Tiempo: {$tiempo}ms");
    return $tiempo;
}

// =============================================
// INICIALIZACIÓN DE FUNCIONES GLOBALES
// =============================================

// Crear directorio de logs si no existe
if (!file_exists(RUTA_BASE . '/logs')) {
    mkdir(RUTA_BASE . '/logs', 0755, true);
}

// Registrar shutdown function para manejar errores fatales
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        logApp("ERROR FATAL: {$error['message']} en {$error['file']}:{$error['line']}", 'ERROR');
        
        if (ENTORNO === 'produccion' && !headers_sent()) {
            header('HTTP/1.1 500 Error del Servidor');
            echo '<h1>Error del Sistema</h1>';
            echo '<p>Ha ocurrido un error inesperado. Por favor, intentá nuevamente.</p>';
        }
    }
});

?>
