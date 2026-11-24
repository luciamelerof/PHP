<?php
$ruta = __DIR__ . '/biblioteca/xml/autores';

if (!is_dir($ruta)) {
    echo 'El directorio no existe';
} elseif (rmdir($ruta)) {
    echo 'El directorio se ha borrado';
} else {
    echo 'El directorio no se ha borrado (puede que no esté vacío)';
}
