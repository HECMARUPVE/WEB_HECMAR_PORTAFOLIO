<?php
// Entrega el CV para la vista previa (se dibuja con PDF.js dentro de la ventana flotante).
// "inline" = para mostrarse, no como descarga.
require __DIR__ . '/includes/middleware.php';

// sin sesion (o con la cuenta desactivada) no se puede ver el CV
try {
    $usuario = usuario_vigente();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $usuario = null;
}
if (!$usuario) {
    http_response_code(403);
    exit('Inicia sesión para ver el CV.');
}

$ruta = __DIR__ . '/Actividades/Currículum vitae de Hecmar Arnoldo.pdf';

if (!is_file($ruta)) {
    http_response_code(404);
    exit;
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline');
header('Content-Length: ' . filesize($ruta));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=3600');
while (ob_get_level()) {   // el archivo se envia directo, sin pasar por el buffer de errores
    ob_end_clean();
}
readfile($ruta);
exit;
