USE webrestaurantev1;

CREATE TABLE
    productos (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        descripcion TEXT NOT NULL,
        precio INT NOT NULL,
        descuento INT DEFAULT 0,
        iva INT DEFAULT 19,
        ruta_imagen VARCHAR(255),
        fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
        fk_usuario_id BIGINT UNSIGNED,
        FOREIGN KEY (fk_usuario_id) REFERENCES users (id) ON UPDATE CASCADE ON DELETE SET NULL
    );