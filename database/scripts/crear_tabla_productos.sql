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

ALTER TABLE productos
ADD COLUMN ingredientes TEXT NOT NULL;

ALTER TABLE productos
ADD COLUMN updated_at DATETIME DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE productos
RENAME COLUMN fecha_creacion TO created_at;

UPDATE productos
SET
    ingredientes = 'Arroz, papa, zanahoria, pollo, carne de cerdo, huevo, harina de maiz, cebolla cabezona, chicharrón'
WHERE
    id = 9;

UPDATE productos
SET
    ingredientes = 'Papa, zanahoria, pollo, especias, cebolla larga, habichuela, arveja verde, apio'
WHERE
    id = 13;

UPDATE productos
SET
    ingredientes = 'Papa, zanahoria, pollo, especias, cebolla larga, habichuela, arveja verde, trigo'
WHERE
    id = 10;

UPDATE productos
SET
    ingredientes = 'Papa, yuca, platano, zanahoria, pollo, especias, cebolla larga, habichuela, arveja verde'
WHERE
    id = 8;

UPDATE productos
SET
    ingredientes = 'Papa, lenteja, sal, zanahoria, pollo, especias, cebolla larga, ahuyama'
WHERE
    id = 14;

UPDATE productos
SET
    ingredientes = 'Papa, arveja verde, sal, zanahoria, pollo, especias, cebolla larga, ahuyama, durena'
WHERE
    id = 12;

UPDATE productos
SET
    ingredientes = 'Papa, arveja verde, sal, zanahoria, carne de res, especias, cebolla larga, harina de maiz, papa criolla'
WHERE
    id = 4;

UPDATE productos
SET
    ingredientes = 'Papa, arveja verde, sal, zanahoria, carne de res, especias, cebolla larga, harina de maiz, platano colisero'
WHERE
    id = 3;

UPDATE productos
SET
    ingredientes = 'Papa, arveja verde, sal, zanahoria, carne de cerdo, especias, cebolla larga, ricostilla'
WHERE
    id = 15;

UPDATE productos
SET
    ingredientes = 'Maiz blanco, Papa, arveja verde, sal, zanahoria, carne de cerdo, especias, cebolla larga, ricostilla'
WHERE
    id = 7;

UPDATE productos
SET
    ingredientes = 'Mondongo, Papa, arveja verde, sal, zanahoria, carne de cerdo, especias, cebolla larga, ricostilla'
WHERE
    id = 6;

UPDATE productos
SET
    ingredientes = 'Arroz, arveja seca, sal, zanahoria, carne de cerdo, especias, cebolla larga, ajo'
WHERE
    id = 5;

UPDATE productos
SET
    ingredientes = 'Arroz, Frijol seco, sal, zanahoria, carne de cerdo, especias, cebolla larga, ajo, papa, aguacate, platano verde'
WHERE
    id = 2;

UPDATE productos
SET
    ingredientes = 'Platano verde, sal, zanahoria, carne de res, cebolla larga, ajo, papa, papa criolla, guascas'
WHERE
    id = 1;

ALTER TABLE productos
ADD COLUMN fk_categoria_id BIGINT UNSIGNED NULL,
ADD CONSTRAINT fk_productos_categorias FOREIGN KEY (fk_categoria_id) REFERENCES categorias (id) ON UPDATE CASCADE ON DELETE SET NULL;