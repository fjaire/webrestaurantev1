use webrestaurantev1;

CREATE TABLE
    categorias (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL UNIQUE,
        descripcion TEXT NULL,
        fk_usuario_id BIGINT UNSIGNED NULL,
        created_at TIMESTAMP NULL DEFAULT NULL,
        updated_at TIMESTAMP NULL DEFAULT NULL,
        CONSTRAINT fk_categorias_usuarios FOREIGN KEY (fk_usuario_id) REFERENCES users (id) ON UPDATE CASCADE ON DELETE SET NULL
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO
    categorias (
        nombre,
        descripcion,
        fk_usuario_id,
        created_at,
        updated_at
    )
VALUES
    (
        'Desayunos',
        'Productos y platos para el desayuno',
        1,
        NOW (),
        NOW ()
    ),
    (
        'Almuerzos',
        'Platos del día y almuerzos especiales',
        1,
        NOW (),
        NOW ()
    ),
    (
        'Sopas',
        'Sancochos, caldos y cremas',
        1,
        NOW (),
        NOW ()
    ),
    (
        'Bebidas',
        'Jugos naturales, gaseosas y otras bebidas',
        1,
        NOW (),
        NOW ()
    ),
    (
        'Postres',
        'Postres, tortas y dulces',
        1,
        NOW (),
        NOW ()
    ),
    (
        'Panadería',
        'Productos de panadería y repostería',
        1,
        NOW (),
        NOW ()
    ),
    (
        'Comidas rápidas',
        'Hamburguesas, perros calientes y otros',
        1,
        NOW (),
        NOW ()
    );

INSERT INTO
    categorias (
        nombre,
        descripcion,
        fk_usuario_id,
        created_at,
        updated_at
    )
VALUES
    (
        'Plato típico',
        'Platos tradicionales de la gastronomía colombiana',
        1,
        NOW (),
        NOW ()
    );