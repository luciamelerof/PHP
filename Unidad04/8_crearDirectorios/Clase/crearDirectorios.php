<?php
$directorio = __DIR__ . '/biblioteca/xml';

if (!is_dir($directorio)) {
    if (!mkdir($directorio, 0750, true) && !is_dir($directorio)) {
        exit('No se ha podido crear el directorio.');
    }
}

echo 'El directorio se ha creado con éxito.';

