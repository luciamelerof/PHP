<?php
$ruta = __DIR__ . '/biblioteca/xml/libros.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido abrir el fichero');
}


// foreach ($xml->libro as $libro) {
//     if ((string)$libro['codigo'] === 'L001') {
//         echo $libro->titulo;
//         break;
//     }
// }    tambien se puede buscar de esta manera uno en especifico

$seleccion = $xml->xpath('/biblioteca/libro[@codigo="L01"]');

if ($seleccion === false) {
    exit('No se ha podido realizar la busqueda');
}

foreach ($seleccion as $s) {
    echo 'Código: ' . htmlspecialchars($s['codigo'], ENT_QUOTES, 'utf-8') . '<br>';
    echo 'Título: ' . htmlspecialchars($s->titulo, ENT_QUOTES, 'utf-8') . '<br>';
    echo 'Autor: ' . htmlspecialchars($s->autor, ENT_QUOTES, 'utf-8') . '<br>';
}
