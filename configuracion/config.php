<?php
/**
 * Configuración Principal - Ruta Rieles & Flores
 * Todas las configuraciones en español
 */

// =============================================
// CONFIGURACIÓN DEL ENTORNO
// =============================================

define('ENTORNO', 'desarrollo'); // desarrollo | produccion

// =============================================
// CONFIGURACIÓN DE LA BASE DE DATOS
// =============================================

define('SERVIDOR_BD', 'localhost');
define('NOMBRE_BD', 'ruta_rieles_flores');
define('USUARIO_BD', 'tu_usuario');
define('CONTRASENA_BD', 'tu_contrasena');
define('CHARSET_BD', 'utf8mb4');

// =============================================
// CONFIGURACIÓN DEL SITIO WEB
// =============================================

define('NOMBRE_SITIO', 'Ruta Rieles & Flores');
define('URL_SITIO', 'http://localhost/ruta-rieles-flores');
define('EMAIL_SITIO', 'info@ruta-rieles-flores.com');
define('TELEFONO_SITIO', '+54 342 123-4567');
define('VERSION_SITIO', '1.0.0');

// =============================================
// RUTAS DEL SISTEMA
// =============================================

define('RUTA_BASE', dirname(dirname(__FILE__)));
define('RUTA_INCLUDES', RUTA_BASE . '/includes');
define('RUTA_PAGINAS', RUTA_BASE . '/paginas');
define('RUTA_CONFIG', RUTA_BASE . '/configuracion');
define('RUTA_ASSETS', RUTA_BASE . '/assets');

// =============================================
// CONFIGURACIÓN DE RESERVAS
// =============================================

define('MAXIMO_PERSONAS_POR_TOUR', 15);
define('HORARIOS_DISPONIBLES', ['09:00', '14:00', '16:30']);
define('PRECIO_ADULTO', 2500);
define('PRECIO_NINO', 1500);
define('PRECIO_FAMILIA', 6000);

// =============================================
// CONFIGURACIÓN DE SEGURIDAD
// =============================================

define('CLAVE_SEGURIDAD', 'cambiar_esta_clave_en_produccion');

// =============================================
// INICIALIZACIÓN
// =============================================

session_start();
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Configuración de errores según el entorno
if (ENTORNO === 'desarrollo') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

?>
