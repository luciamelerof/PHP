<?php
$ruta = __DIR__ . '/biblioteca/xml/libros.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido abrir el fichero');
}

$seleccion = $xml->xpath('/biblioteca/libro[@codigo="L01"]');

if (empty($seleccion)) {
    exit('El libro no se encuentra en el catálogo');
}

// Cambio titulo del libro
$seleccion[0]->titulo = 'Otro titulo';

// Guardo la modificacion (se efectúa aquí la ejecución)
if ($xml->asXML($ruta) === false) {
    exit('No se ha podido guardar el fichero');
}

echo 'Título actualizado';
