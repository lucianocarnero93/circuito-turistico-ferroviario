-- =============================================
-- BASE DE DATOS: Ruta Rieles & Flores
-- =============================================

CREATE DATABASE IF NOT EXISTS ruta_rieles_flores 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE ruta_rieles_flores;

-- =============================================
-- TABLA: paradas (Puntos del circuito)
-- =============================================

CREATE TABLE paradas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion_corta TEXT,
    descripcion_larga TEXT,
    imagen VARCHAR(255),
    icono VARCHAR(10) DEFAULT '📍',
    orden INT NOT NULL DEFAULT 0,
    destacada BOOLEAN DEFAULT FALSE,
    tiempo_estimado INT DEFAULT 15, -- en minutos
    distancia DECIMAL(5,2) DEFAULT 0, -- en km desde inicio
    tipo_actividad ENUM('historica', 'natural', 'gastronomica', 'recreativa') DEFAULT 'historica',
    qr_data TEXT, -- Datos para el código QR
    latitud DECIMAL(10, 8),
    longitud DECIMAL(11, 8),
    activa BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLA: tours (Fechas y horarios disponibles)
-- =============================================

CREATE TABLE tours (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    cupos_totales INT DEFAULT 15,
    cupos_disponibles INT DEFAULT 15,
    guia_asignado VARCHAR(100),
    precio_adulto DECIMAL(8,2) DEFAULT 2500.00,
    precio_nino DECIMAL(8,2) DEFAULT 1500.00,
    precio_familia DECIMAL(8,2) DEFAULT 6000.00,
    estado ENUM('disponible', 'completo', 'cancelado') DEFAULT 'disponible',
    notas TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- TABLA: reservas (Reservas de los clientes)
-- =============================================

CREATE TABLE reservas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo_reserva VARCHAR(20) UNIQUE NOT NULL,
    tour_id INT NOT NULL,
    nombre_contacto VARCHAR(100) NOT NULL,
    email_contacto VARCHAR(150) NOT NULL,
    telefono_contacto VARCHAR(20),
    cantidad_adultos INT DEFAULT 1,
    cantidad_ninos INT DEFAULT 0,
    total_personas INT NOT NULL,
    precio_total DECIMAL(8,2) NOT NULL,
    estado ENUM('pendiente', 'confirmada', 'cancelada', 'completada') DEFAULT 'pendiente',
    token_confirmacion VARCHAR(100),
    fecha_confirmacion TIMESTAMP NULL,
    notas TEXT,
    ip_cliente VARCHAR(45),
    user_agent TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE
);

-- =============================================
-- TABLA: testimonios (Comentarios de clientes)
-- =============================================

CREATE TABLE testimonios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    comentario TEXT NOT NULL,
    puntuacion TINYINT DEFAULT 5, -- 1-5 estrellas
    aprobado BOOLEAN DEFAULT FALSE,
    reserva_id INT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reserva_id) REFERENCES reservas(id) ON DELETE SET NULL
);

-- =============================================
-- TABLA: juegos (Juegos interactivos)
-- =============================================

CREATE TABLE juegos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    tipo ENUM('memoria', 'trivia', 'busqueda', 'rompecabezas') NOT NULL,
    parada_id INT,
    datos_juego JSON, -- Configuración específica del juego
    activo BOOLEAN DEFAULT TRUE,
    orden INT DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parada_id) REFERENCES paradas(id) ON DELETE SET NULL
);

-- =============================================
-- TABLA: gastronomia (Opciones gastronómicas)
-- =============================================

CREATE TABLE gastronomia (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    tipo ENUM('restaurante', 'cafe', 'heladeria', 'panaderia', 'productos_regionales') NOT NULL,
    descripcion TEXT,
    direccion TEXT,
    telefono VARCHAR(20),
    horario TEXT,
    imagen VARCHAR(255),
    parada_id INT,
    recomendado BOOLEAN DEFAULT FALSE,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parada_id) REFERENCES paradas(id) ON DELETE SET NULL
);

-- =============================================
-- TABLA: usuarios (Administradores y guías)
-- =============================================

CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    rol ENUM('admin', 'guia') DEFAULT 'guia',
    activo BOOLEAN DEFAULT TRUE,
    ultimo_login TIMESTAMP NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- TABLA: newsletter (Suscriptores)
-- =============================================

CREATE TABLE newsletter (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(150) UNIQUE NOT NULL,
    nombre VARCHAR(100),
    activo BOOLEAN DEFAULT TRUE,
    token_confirmacion VARCHAR(100),
    confirmado BOOLEAN DEFAULT FALSE,
    fecha_suscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_confirmacion TIMESTAMP NULL
);

-- =============================================
-- INSERCIÓN DE DATOS INICIALES
-- =============================================

-- Insertar paradas del circuito
INSERT INTO paradas (nombre, descripcion_corta, descripcion_larga, imagen, icono, orden, destacada, tiempo_estimado, distancia, tipo_actividad) VALUES
(
    'Estación Belgrano', 
    'Punto de partida de nuestro circuito histórico', 
    'La Estación Belgrano fue inaugurada en 1905 y representó el auge del ferrocarril en Santa Fe. Desde aquí partían trenes que conectaban la ciudad con todo el país. En esta parada reviviremos la época dorada del ferrocarril a través de fotografías históricas y anécdotas de la vida ferroviaria.',
    'assets/images/paradas/estacion-belgrano.jpg',
    '🚂',
    1,
    TRUE,
    20,
    0.0,
    'historica'
),
(
    'Mirador de los Rieles', 
    'Vista panorámica de las vías y talleres antiguos', 
    'Desde este punto estratégico podremos observar la extensión de las vías férreas y los antiguos talleres donde se reparaban las locomotoras. Aprenderemos sobre el funcionamiento del ferrocarril y su impacto en el desarrollo industrial de Santa Fe.',
    'assets/images/paradas/mirador-rieles.jpg',
    '👀',
    2,
    TRUE,
    15,
    1.2,
    'historica'
),
(
    'Jardín de los Sentidos', 
    'Descubrí la flora nativa de Santa Fe', 
    'Un espacio verde donde identificaremos especies nativas como el Lapacho, Jacarandá, Ceibo y Tipa. A través de actividades sensoriales, exploraremos texturas, aromas y sonidos de nuestra flora local. Ideal para conectar con la naturaleza urbana.',
    'assets/images/paradas/jardin-sentidos.jpg',
    '🌿',
    3,
    TRUE,
    25,
    2.1,
    'natural'
),
(
    'Pausa Gastronómica', 
    'Degustación de sabores locales', 
    'Parada para recuperar energías con productos típicos de Santa Fe. Degustaremos alfajores santafesinos, dulces regionales y bebidas tradicionales. Conoceremos la historia detrás de estos sabores y su relación con la cultura local.',
    'assets/images/paradas/pausa-gastronomica.jpg',
    '🍽️',
    4,
    FALSE,
    30,
    3.3,
    'gastronomica'
),
(
    'Mural de la Memoria', 
    'Arte callejero que cuenta nuestra historia', 
    'Un colorido mural realizado por artistas locales que representa la historia del barrio y su relación con el ferrocarril. Cada elemento tiene un significado especial que descubriremos juntos. Perfecto para fotos y reflexión.',
    'assets/images/paradas/mural-memoria.jpg',
    '🎨',
    5,
    FALSE,
    15,
    4.1,
    'recreativa'
),
(
    'Casa del Jefe del Ferrocarril', 
    'Historia de las familias ferroviarias', 
    'Esta casona histórica fue hogar del primer jefe de la estación. Conoceremos cómo vivían las familias ligadas al ferrocarril y las tradiciones que se mantienen hasta hoy en el barrio.',
    'assets/images/paradas/casa-jefe.jpg',
    '🏠',
    6,
    FALSE,
    20,
    4.8,
    'historica'
),
(
    'Plaza de los Niños', 
    'Juegos y actividades para los más pequeños', 
    'Espacio recreativo con juegos infantiles tematizados sobre el ferrocarril. Los niños podrán disfrutar de actividades lúdicas mientras aprenden sobre la historia de forma divertida.',
    'assets/images/paradas/plaza-ninos.jpg',
    '🎪',
    7,
    FALSE,
    25,
    5.2,
    'recreativa'
);

-- Insertar tours disponibles para el próximo mes
INSERT INTO tours (fecha, hora, cupos_totales, cupos_disponibles, guia_asignado) VALUES
(CURDATE() + INTERVAL 1 DAY, '09:00:00', 15, 15, 'María González'),
(CURDATE() + INTERVAL 1 DAY, '14:00:00', 15, 15, 'Carlos Rodríguez'),
(CURDATE() + INTERVAL 2 DAY, '09:00:00', 15, 15, 'Ana Martínez'),
(CURDATE() + INTERVAL 2 DAY, '16:30:00', 15, 15, 'Pedro Sánchez'),
(CURDATE() + INTERVAL 3 DAY, '09:00:00', 15, 15, 'María González'),
(CURDATE() + INTERVAL 5 DAY, '14:00:00', 15, 15, 'Carlos Rodríguez'),
(CURDATE() + INTERVAL 7 DAY, '09:00:00', 15, 15, 'Ana Martínez');

-- Insertar juegos interactivos
INSERT INTO juegos (nombre, descripcion, tipo, parada_id, datos_juego) VALUES
(
    'Memoria Ferroviaria',
    'Encuentra las parejas de elementos relacionados con el ferrocarril',
    'memoria',
    1,
    '{"pares": 8, "tema": "ferrocarril", "dificultad": "facil"}'
),
(
    'Trivia Histórica',
    'Responde preguntas sobre la historia del ferrocarril en Santa Fe',
    'trivia',
    2,
    '{"preguntas": 10, "categorias": ["historia", "tecnologia"], "dificultad": "medio"}'
),
(
    'Búsqueda de Flores',
    'Encuentra las especies nativas en el jardín',
    'busqueda',
    3,
    '{"objetivos": 5, "area": "jardin", "dificultad": "facil"}'
),
(
    'Rompecabezas del Mural',
    'Armá el rompecabezas del mural de la memoria',
    'rompecabezas',
    5,
    '{"piezas": 12, "imagen": "mural.jpg", "dificultad": "medio"}'
);

-- Insertar opciones gastronómicas
INSERT INTO gastronomia (nombre, tipo, descripcion, direccion, telefono, horario, parada_id, recomendado) VALUES
(
    'La Estación Café',
    'cafe',
    'Café temático ferroviario con productos artesanales',
    'Av. Belgrano 1250',
    '342-1234567',
    'Lunes a Domingo 8:00-20:00',
    1,
    TRUE
),
(
    'Dulces del Alvear',
    'productos_regionales',
    'Alfajores y dulces regionales caseros',
    'Calle Alvear 567',
    '342-7654321',
    'Martes a Domingo 10:00-18:00',
    4,
    TRUE
),
(
    'Heladería Viajera',
    'heladeria',
    'Helados artesanales con sabores regionales',
    'Candioti Norte 234',
    '342-5558888',
    'Todos los días 12:00-22:00',
    4,
    FALSE
);

-- Insertar usuario administrador (contraseña: admin123)
INSERT INTO usuarios (username, email, password_hash, nombre_completo, rol) VALUES
(
    'admin',
    'admin@ruta-rieles-flores.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin123
    'Administrador Principal',
    'admin'
);

-- Insertar testimonios de ejemplo
INSERT INTO testimonios (nombre, email, comentario, puntuacion, aprobado) VALUES
(
    'Familia González',
    'familia.gonzalez@email.com',
    'Una experiencia increíble para toda la familia. Los niños aprendieron jugando y nosotros redescubrimos la ciudad. Los guías son muy amables y conocedores.',
    5,
    TRUE
),
(
    'Martín y Laura',
    'martin.laura@email.com',
    'La combinación perfecta entre historia, naturaleza y gastronomía. Los juegos para los niños fueron un acierto total. ¡Volveremos!',
    5,
    TRUE
),
(
    'Carlos Fernández',
    'carlos.f@email.com',
    'Excelente circuito. Muy bien organizado, puntual y educativo. Recomendable 100% para familias con niños.',
    4,
    TRUE
);

-- =============================================
-- ÍNDICES PARA MEJOR RENDIMIENTO
-- =============================================

CREATE INDEX idx_paradas_orden ON paradas(orden);
CREATE INDEX idx_paradas_destacada ON paradas(destacada);
CREATE INDEX idx_tours_fecha ON tours(fecha);
CREATE INDEX idx_tours_estado ON tours(estado);
CREATE INDEX idx_reservas_codigo ON reservas(codigo_reserva);
CREATE INDEX idx_reservas_tour_id ON reservas(tour_id);
CREATE INDEX idx_reservas_estado ON reservas(estado);
CREATE INDEX idx_testimonios_aprobado ON testimonios(aprobado);
CREATE INDEX idx_juegos_parada_id ON juegos(parada_id);
CREATE INDEX idx_gastronomia_parada_id ON gastronomia(parada_id);
CREATE INDEX idx_usuarios_email ON usuarios(email);

-- =============================================
-- VISTAS ÚTILES
-- =============================================

CREATE VIEW vista_tours_proximos AS
SELECT 
    t.*,
    COUNT(r.id) as reservas_confirmadas,
    (t.cupos_totales - COUNT(r.id)) as cupos_reales
FROM tours t
LEFT JOIN reservas r ON t.id = r.tour_id AND r.estado = 'confirmada'
WHERE t.fecha >= CURDATE() AND t.estado = 'disponible'
GROUP BY t.id;

CREATE VIEW vista_paradas_completas AS
SELECT 
    p.*,
    COUNT(DISTINCT j.id) as cantidad_juegos,
    COUNT(DISTINCT g.id) as cantidad_gastronomia
FROM paradas p
LEFT JOIN juegos j ON p.id = j.parada_id AND j.activo = TRUE
LEFT JOIN gastronomia g ON p.id = g.parada_id AND g.activo = TRUE
WHERE p.activa = TRUE
GROUP BY p.id;

-- =============================================
-- PROCEDIMIENTOS ALMACENADOS
-- =============================================

DELIMITER //

CREATE PROCEDURE sp_actualizar_cupos_tour(IN tour_id INT)
BEGIN
    DECLARE reservas_confirmadas INT;
    
    SELECT COUNT(*) INTO reservas_confirmadas
    FROM reservas 
    WHERE tour_id = tour_id AND estado = 'confirmada';
    
    UPDATE tours 
    SET cupos_disponibles = cupos_totales - reservas_confirmadas
    WHERE id = tour_id;
    
    -- Si no hay cupos disponibles, marcar como completo
    IF (SELECT cupos_disponibles FROM tours WHERE id = tour_id) <= 0 THEN
        UPDATE tours SET estado = 'completo' WHERE id = tour_id;
    END IF;
END//

CREATE PROCEDURE sp_generar_codigo_reserva(OUT codigo VARCHAR(20))
BEGIN
    DECLARE nuevo_codigo VARCHAR(20);
    DECLARE existe INT DEFAULT 1;
    
    WHILE existe > 0 DO
        SET nuevo_codigo = CONCAT('RRF', DATE_FORMAT(NOW(), '%y%m'), LPAD(FLOOR(RAND() * 10000), 4, '0'));
        
        SELECT COUNT(*) INTO existe 
        FROM reservas 
        WHERE codigo_reserva = nuevo_codigo;
    END WHILE;
    
    SET codigo = nuevo_codigo;
END//

DELIMITER ;

-- =============================================
-- TRIGGERS
-- =============================================

DELIMITER //

CREATE TRIGGER after_insert_reserva
    AFTER INSERT ON reservas
    FOR EACH ROW
BEGIN
    CALL sp_actualizar_cupos_tour(NEW.tour_id);
END//

CREATE TRIGGER after_update_reserva
    AFTER UPDATE ON reservas
    FOR EACH ROW
BEGIN
    IF OLD.estado != NEW.estado THEN
        CALL sp_actualizar_cupos_tour(NEW.tour_id);
    END IF;
END//

DELIMITER ;

-- =============================================
-- MENSAJE FINAL
-- =============================================

SELECT 'Base de datos Ruta Rieles & Flores creada exitosamente!' as mensaje;
