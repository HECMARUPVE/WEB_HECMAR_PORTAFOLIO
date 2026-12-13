<?php
require __DIR__ . '/includes/middleware.php';

// sin sesion (o con la cuenta desactivada) no hay descarga
requiere_login();

$proyectos = require __DIR__ . '/includes/proyectos.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// solo se entregan archivos de la lista (nunca una ruta escrita por el usuario)
if (!$id || !isset($proyectos[$id])) {
    http_response_code(404);
    exit('Proyecto no encontrado.');
}

$archivo = $proyectos[$id]['archivo'];
$ruta    = __DIR__ . '/Actividades/' . $archivo;

if (!is_file($ruta)) {
    http_response_code(404);
    exit('Archivo no encontrado.');
}

$tipos = [
    'pdf'  => 'application/pdf',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];
$extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

header('Content-Type: ' . ($tipos[$extension] ?? 'application/octet-stream'));
header("Content-Disposition: attachment; filename*=UTF-8''" . rawurlencode($archivo));
header('Content-Length: ' . filesize($ruta));
header('X-Content-Type-Options: nosniff');
while (ob_get_level()) {   // el archivo se envia directo, sin pasar por el buffer de errores
    ob_end_clean();
}
readfile($ruta);
exit;
