<?php
$ruta = __DIR__ . '/biblioteca/xml/libros.xml';
// Como el opendir pero para xml (devuelve obj xml / false)
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido abrir el fichero');
}

foreach ($xml->libro as $libro) {
    $titulo = (string) $libro->titulo;
    $autor = (string) $libro->autor;
    $codigo = (string) $libro['codigo'];

    echo htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') . "<br>";
    echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8')  . "<br>";
    echo htmlspecialchars($autor, ENT_QUOTES, 'UTF-8') . "<br>";
}



