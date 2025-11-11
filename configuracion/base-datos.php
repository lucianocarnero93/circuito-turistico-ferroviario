<?php
/**
 * Conexión a Base de Datos - Ruta Rieles & Flores
 */

require_once 'config.php';

class BaseDatos {
    private $conexion;
    private $estado = false;
    private $mensaje_error = '';

    public function __construct() {
        $this->conectar();
    }

    private function conectar() {
        try {
            $dsn = "mysql:host=" . SERVIDOR_BD . ";dbname=" . NOMBRE_BD . ";charset=" . CHARSET_BD;
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $this->conexion = new PDO($dsn, USUARIO_BD, CONTRASENA_BD, $opciones);
            $this->estado = true;
            
        } catch (PDOException $error) {
            $this->mensaje_error = $error->getMessage();
            $this->manejarErrorConexion();
        }
    }

    public function obtenerConexion() {
        return $this->conexion;
    }

    public function estaConectada() {
        return $this->estado;
    }

    public function obtenerError() {
        return $this->mensaje_error;
    }

    private function manejarErrorConexion() {
        error_log("Error de base de datos: " . $this->mensaje_error);
        
        if (!headers_sent()) {
            if (ENTORNO === 'desarrollo') {
                die("Error de conexión a la base de datos: " . $this->mensaje_error);
            } else {
                header('HTTP/1.1 500 Error del Servidor');
                include RUTA_PAGINAS . '/error-bd.php';
                exit;
            }
        }
    }

    // Métodos útiles para consultas
    public function ejecutarConsulta($sql, $parametros = []) {
        try {
            $declaracion = $this->conexion->prepare($sql);
            $declaracion->execute($parametros);
            return $declaracion;
        } catch (PDOException $error) {
            error_log("Error en consulta: " . $error->getMessage());
            return false;
        }
    }

    public function obtenerUno($sql, $parametros = []) {
        $declaracion = $this->ejecutarConsulta($sql, $parametros);
        return $declaracion ? $declaracion->fetch() : false;
    }

    public function obtenerTodos($sql, $parametros = []) {
        $declaracion = $this->ejecutarConsulta($sql, $parametros);
        return $declaracion ? $declaracion->fetchAll() : [];
    }
}

// Crear instancia global de la base de datos
$baseDatos = new BaseDatos();
$conexion = $baseDatos->obtenerConexion();

?>
