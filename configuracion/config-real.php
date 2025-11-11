<?php
/**
 * Configuración REAL para MySQL 8.0
 */

// =============================================
// CONFIGURACIÓN DE LA BASE DE DATOS - MySQL 8.0
// =============================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'ruta_rieles_flores');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// =============================================
// CONFIGURACIÓN DEL SITIO
// =============================================
define('URL_SITIO', 'http://localhost:8000');
define('NOMBRE_SITIO', 'Ruta Rieles & Flores');
define('SITE_VERSION', '1.0.0');
define('ENTORNO', 'produccion');

// =============================================
// CONFIGURACIÓN DE LA APLICACIÓN
// =============================================
define('PRECIO_ADULTO', 2500);
define('PRECIO_NINO', 1500);
define('PRECIO_FAMILIA', 6000);
define('MAXIMO_PERSONAS_POR_TOUR', 20);
define('HORARIOS_DISPONIBLES', ['09:00', '11:00', '15:00', '17:00']);

// =============================================
// RUTAS
// =============================================
define('RUTA_BASE', dirname(__DIR__));

// =============================================
// CONEXIÓN A LA BASE DE DATOS - Compatible MySQL 8.0
// =============================================
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        // Opción importante para MySQL 8.0
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
    ];
    
    $conexion = new PDO($dsn, DB_USER, DB_PASS, $opciones);
    
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// =============================================
// INCLUIR FUNCIONES
// =============================================
require_once RUTA_BASE . '/includes/functions.php';

// Configuración de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
