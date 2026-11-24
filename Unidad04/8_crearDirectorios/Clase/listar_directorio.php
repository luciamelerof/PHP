<?php
$ruta = __DIR__ . '/biblioteca';
$directorio = opendir($ruta);

if ($directorio === false) {
    exit('No se ha podido abrir el directorio');
}

try {
    while (($entrada = readdir($directorio)) !== false) {
        if ($entrada === "." || $entrada === '..') {
            continue;
        }

        $rutaCompleta = $ruta . DIRECTORY_SEPARATOR . $entrada;

        echo htmlspecialchars($rutaCompleta, ENT_QUOTES, 'UTF-8') . '<br>';
    }
} finally {
    closedir($directorio);
}
