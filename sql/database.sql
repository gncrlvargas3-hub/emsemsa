-- Base de datos para el gestor de noticias EMSEMSA
CREATE DATABASE IF NOT EXISTS emsemsa;
USE emsemsa;

-- Tabla de Usuarios (Administradores)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Noticias
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    subtitulo VARCHAR(255),
    resumen TEXT,
    contenido TEXT NOT NULL,
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    usuario_id INT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Multimedia (Imágenes y Videos)
CREATE TABLE IF NOT EXISTS multimedia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    noticia_id INT NOT NULL,
    tipo ENUM('imagen', 'video') NOT NULL,
    ruta_enlace TEXT NOT NULL,
    es_destacada BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Procedimientos Almacenados

DELIMITER //

-- Procedimiento para crear una noticia
CREATE PROCEDURE sp_crear_noticia(
    IN p_titulo VARCHAR(255),
    IN p_subtitulo VARCHAR(255),
    IN p_resumen TEXT,
    IN p_contenido TEXT,
    IN p_usuario_id INT,
    OUT p_noticia_id INT
)
BEGIN
    INSERT INTO noticias (titulo, subtitulo, resumen, contenido, usuario_id)
    VALUES (p_titulo, p_subtitulo, p_resumen, p_contenido, p_usuario_id);

    SET p_noticia_id = LAST_INSERT_ID();
END //

-- Procedimiento para editar una noticia
CREATE PROCEDURE sp_editar_noticia(
    IN p_id INT,
    IN p_titulo VARCHAR(255),
    IN p_subtitulo VARCHAR(255),
    IN p_resumen TEXT,
    IN p_contenido TEXT
)
BEGIN
    UPDATE noticias
    SET titulo = p_titulo,
        subtitulo = p_subtitulo,
        resumen = p_resumen,
        contenido = p_contenido
    WHERE id = p_id;
END //

-- Procedimiento para eliminar una noticia
CREATE PROCEDURE sp_eliminar_noticia(
    IN p_id INT
)
BEGIN
    DELETE FROM noticias WHERE id = p_id;
END //

DELIMITER ;

-- Usuario administrador por defecto (password: admin123)
INSERT INTO usuarios (username, password, nombre) VALUES
('admin', '$2y$10$5nTHbxSI40EXXtyNBDKZtuV5oYvDNpTFmpbCmwCddRg9Jd7APngIO', 'Administrador');
