<?php
    $ruta = __DIR__ . '/biblioteca/xml/libros.xml';
    // Como el opendir pero para xml (devuelve obj xml / false)
    $xml = simplexml_load_file($ruta);

    if($xml === false) {
        exit('No se ha podido abrir el fichero');
    }

    foreach($xml->libro as $libro) {
        echo $libro->titulo . "<br>";
        echo $libro->autor . "<br>";
    }


