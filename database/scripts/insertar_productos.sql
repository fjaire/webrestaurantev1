USE webrestaurantev1;

INSERT INTO
    productos (
        nombre,
        descripcion,
        precio,
        descuento,
        iva,
        ruta_imagen,
        fecha_creacion,
        fk_usuario_id
    )
VALUES
    (
        'Ajíaco',
        'Tradicional sopa colombiana con pollo, papa criolla, mazorca y guascas, acompañada de crema y alcaparras.',
        18000,
        10,
        19,
        'C:\\frank\Imagenes\\restaurante\\ajiaco.png',
        CURRENT_TIMESTAMP,
        1
    ),
    (
        'Bandeja paisa',
        'Plato típico colombiano con fríjoles, arroz, carne molida, chicharrón, huevo, chorizo, arepa y aguacate.',
        25000,
        5,
        19,
        'C:\\frank\\Imagenes\\restaurante\\bandejapaisa.png',
        CURRENT_TIMESTAMP,
        1
    ),
    (
        'Sopa de colí',
        'Sopa tradicional colombiana preparada con colí, verduras y condimentos, de sabor casero y reconfortante.',
        14000,
        0,
        19,
        'C:\\frank\\Imagenes\\restaurante\\colisero.png',
        CURRENT_TIMESTAMP,
        1
    ),
    (
        'Sopa de cuchuco',
        'Sopa tradicional colombiana de cuchuco de maíz, carne de cerdo, papa, verduras y especias.',
        22000,
        8,
        19,
        'C:\\frank\\Imagenes\\restaurante\\cuchuco.png',
        CURRENT_TIMESTAMP,
        1
    ),
    (
        'Lechona tolimense',
        'Plato típico del Tolima con cerdo relleno de arroz, arvejas y especias, horneado hasta quedar crujiente.',
        7000,
        0,
        19,
        'C:\\frank\\Imagenes\\restaurante\\lechona.png',
        CURRENT_TIMESTAMP,
        1
    );

INSERT INTO
    productos (
        nombre,
        descripcion,
        precio,
        descuento,
        iva,
        ruta_imagen,
        fecha_creacion,
        fk_usuario_id
    )
VALUES
    (
        'Mondongo',
        'Sopa tradicional preparada con mondongo, papa, yuca, verduras y especias, de delicioso sabor casero.',
        18000,
        10,
        19,
        'C:\\frank\\Imagenes\\restaurante\\mondongo.png',
        CURRENT_TIMESTAMP,
        1
    ),
    (
        'Mute',
        'Sopa tradicional preparada con maíz, carne de cerdo, papa, fríjoles y verduras, de sabor casero.',
        25000,
        5,
        19,
        'C:\\frank\\Imagenes\\restaurante\\mute.png',
        CURRENT_TIMESTAMP,
        1
    ),
    (
        'Sopa de sancocho',
        'Sopa tradicional preparada con pollo o carne, plátano, yuca, papa, mazorca y verduras, de sabor casero.',
        14000,
        0,
        19,
        'C:\\frank\\Imagenes\\restaurante\\sancocho.png',
        CURRENT_TIMESTAMP,
        1
    ),
    (
        'Tamal',
        'Tamal tradicional tolimense preparado con masa de maíz, pollo, cerdo, huevo, zanahoria y arvejas, envuelto en hojas de plátano.',
        22000,
        8,
        19,
        'C:\\frank\Imagenes\\restaurante\\tamal.png',
        CURRENT_TIMESTAMP,
        1
    ),
    (
        'Sopa de trigo',
        'Sopa tradicional colombiana preparada con trigo, papa, carne, verduras y especias, de delicioso sabor casero.',
        7000,
        0,
        19,
        'C:\\frank\\Imagenes\\restaurante\\sopadetrigo.png',
        CURRENT_TIMESTAMP,
        1
    );

UPDATE productos
SET
    fk_categoria_id = 2
WHERE
    id = 1;

UPDATE productos
SET
    fk_categoria_id = 2
WHERE
    id = 2;

UPDATE productos
SET
    fk_categoria_id = 2
WHERE
    id = 3;

UPDATE productos
SET
    fk_categoria_id = 3
WHERE
    id = 4;