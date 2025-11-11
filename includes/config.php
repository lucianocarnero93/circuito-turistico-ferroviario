<?php
/**
 * Configuración de la Base de Datos y Configuraciones Globales
 * Ruta Rieles & Flores
 */

// =============================================
// CONFIGURACIÓN DE LA BASE DE DATOS
// =============================================

// Datos de conexión a la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'ruta_rieles_flores');
define('DB_USER', 'tu_usuario');      // Cambiar por tu usuario de MySQL
define('DB_PASS', 'tu_password');     // Cambiar por tu contraseña de MySQL
define('DB_CHARSET', 'utf8mb4');

// =============================================
// CONFIGURACIÓN DEL SITIO WEB
// =============================================

define('SITE_NAME', 'Ruta Rieles & Flores');
define('SITE_URL', 'http://localhost/ruta-rieles-flores'); // Cambiar por tu dominio
define('SITE_EMAIL', 'info@ruta-rieles-flores.com');
define('SITE_VERSION', '1.0.0');

// Configuración de rutas
define('BASE_PATH', dirname(dirname(__FILE__)));
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('PAGES_PATH', BASE_PATH . '/pages');
define('ASSETS_PATH', BASE_PATH . '/assets');

// =============================================
// CONFIGURACIÓN DE EMAIL
// =============================================

define('EMAIL_HOST', 'smtp.tudominio.com');
define('EMAIL_USER', 'notificaciones@tudominio.com');
define('EMAIL_PASS', 'tu_password_email');
define('EMAIL_PORT', 587);

// =============================================
// CONFIGURACIÓN DE LA APLICACIÓN
// =============================================

// Configuración de reservas
define('MAX_PERSONAS_POR_TOUR', 15);
define('HORARIOS_DISPONIBLES', ['09:00', '14:00', '16:30']);
define('PRECIO_ADULTO', 2500);
define('PRECIO_NINO', 1500);
define('PRECIO_FAMILIA', 6000); // 2 adultos + 2 niños

// =============================================
// CONEXIÓN A LA BASE DE DATOS
// =============================================

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
    
} catch (PDOException $e) {
    // En producción, mostrar un error amigable
    error_log("Error de conexión a la base de datos: " . $e->getMessage());
    
    // Mostrar página de error personalizada
    if (!headers_sent()) {
        header('HTTP/1.1 500 Error del Servidor');
        include 'error-db.php'; // Crearemos este archivo después
        exit;
    }
}

// =============================================
// FUNCIONES DE SEGURIDAD
// =============================================

// Iniciar sesión segura
session_start();

// Configurar zona horaria
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Función para sanitizar datos
function sanitizar($dato) {
    if (is_array($dato)) {
        return array_map('sanitizar', $dato);
    }
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

// Función para generar tokens CSRF
function generarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verificar token CSRF
function verificarTokenCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// =============================================
// FUNCIONES DE UTILIDAD
// =============================================

// Función para formatear fechas en español
function formatearFecha($fecha, $formato = 'completo') {
    $formato = [
        'completo' => 'd/m/Y \a \l\a\s H:i',
        'fecha' => 'd/m/Y',
        'hora' => 'H:i'
    ];
    
    $fecha_obj = new DateTime($fecha);
    return $fecha_obj->format($formato[$formato] ?? $formato['completo']);
}

// Función para redireccionar
function redireccionar($url, $codigo = 302) {
    if (!headers_sent()) {
        header("Location: $url", true, $codigo);
        exit;
    } else {
        echo "<script>window.location.href='$url';</script>";
        exit;
    }
}

// Función para debug (solo en desarrollo)
function debug($data, $detener = true) {
    if (isset($_GET['debug'])) {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        if ($detener) exit;
    }
}

// =============================================
// CONFIGURACIÓN DE ERRORES
// =============================================

// Mostrar errores solo en desarrollo
if (isset($_GET['debug']) || $_SERVER['SERVER_NAME'] == 'localhost') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

?>
