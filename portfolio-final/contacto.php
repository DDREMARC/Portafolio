<?php
// contacto.php - guarda el formulario de contacto en MySQL (InfinityFree).
// Misma idea que la ruta /validar del spa (INSERT con ?), pero en PHP.
// Los datos de conexion van en config.php (copia de config.sample.php).

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
ini_set('display_errors', '0'); // un aviso de PHP romperia el JSON

function responder($codigo, $ok, $mensaje)
{
    http_response_code($codigo);
    echo json_encode(array('ok' => $ok, 'message' => $mensaje), JSON_UNESCAPED_UNICODE);
    exit;
}

function campo($nombre)
{
    return isset($_POST[$nombre]) && is_string($_POST[$nombre]) ? trim($_POST[$nombre]) : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, false, 'Este formulario solo acepta envíos por POST.');
}

// Campo trampa: las personas no lo ven; si llega lleno es un bot
if (campo('website') !== '') {
    responder(200, true, 'Mensaje enviado. ¡Gracias!');
}

$nombre     = campo('name');
$celular    = campo('phone');
$correo     = campo('email');
$comentario = campo('message');

// Validacion en el servidor
if (!preg_match('/^.{2,80}$/u', $nombre)) {
    responder(422, false, 'Escribe tu nombre (entre 2 y 80 caracteres).');
}
if ($celular !== '' && !preg_match('/^[0-9]{9}$/', $celular)) {
    responder(422, false, 'El celular debe tener 9 dígitos.');
}
if (strlen($correo) > 120 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    responder(422, false, 'Escribe un correo válido.');
}
if (!preg_match('/^.{5,2000}$/us', $comentario)) {
    responder(422, false, 'El mensaje debe tener entre 5 y 2000 caracteres.');
}

$archivo = __DIR__ . '/config.php';
if (!is_file($archivo)) {
    responder(500, false, 'El formulario todavía no está configurado en el servidor.');
}
$config = require $archivo;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = new mysqli($config['host'], $config['usuario'], $config['clave'], $config['base']);
    $conexion->set_charset('utf8mb4');

    $conexion->query(
        'CREATE TABLE IF NOT EXISTS contactos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(80) NOT NULL,
            celular VARCHAR(9) NOT NULL,
            correo VARCHAR(120) NOT NULL,
            comentario TEXT NOT NULL,
            creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) DEFAULT CHARSET=utf8mb4'
    );

    // Consulta preparada: evita inyeccion SQL
    $registrar = $conexion->prepare(
        'INSERT INTO contactos (nombre, celular, correo, comentario) VALUES (?, ?, ?, ?)'
    );
    $registrar->bind_param('ssss', $nombre, $celular, $correo, $comentario);
    $registrar->execute();

    $registrar->close();
    $conexion->close();
} catch (Throwable $e) {
    error_log('contacto.php: ' . $e->getMessage());
    responder(500, false, 'No se pudo guardar el mensaje. Inténtalo más tarde.');
}

responder(200, true, 'Registro exitoso. ¡Gracias por escribirme!');
