<?php
    $original = __DIR__ . '/../practica_ficheros/datos/notas.txt';
    $copia =  __DIR__ . '/../practica_ficheros/datos/notas_copia.txt';
    $renombre = __DIR__ . '/../practica_ficheros/datos/registro_renombrado.txt';

    copy($original, $copia);
    rename($original, $renombre);

    unlink($renombre);
    
    echo '<pre>';
    echo htmlspecialchars(file_get_contents($copia));

    echo htmlspecialchars(file_get_contents($renombre));
    echo '</pre>';
