<?php

declare(strict_types=1);

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$ruta = __DIR__ . '/peliculas/xml/peliculas.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido abrir el fichero XML.');
}

$total = 0;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo películas - Práctica</title>
</head>

<body>
    <h1>Catálogo de películas</h1>
    <?php if (count($xml->pelicula)  === 0): ?>
        <p>No hay películas disponibles en el catálogo.</p>
    <?php else: ?>
        <table style="border: 1px solid black" cellpadding="5">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Título</th>
                    <th>Director</th>
                    <th>Año</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($xml->pelicula as $pelicula): ?>
                    <?php
                    $total++;
                    $codigo = (string)$pelicula['codigo'];
                    $titulo = (string)$pelicula->titulo;
                    $director = (string)$pelicula->director;
                    $anio = (string)$pelicula->anio;
                    ?>
                    <tr>
                        <td><?= escapar($codigo) ?></td>
                        <td><?= escapar($titulo) ?></td>
                        <td><?= escapar($director) ?></td>
                        <td><?= escapar($anio) ?></td>
                        <td><a href="editar_pelicula.php?codigo=<?= urldecode($codigo) ?>&titulo=<?= urlencode($titulo) ?>&director=<?= urldecode($director) ?>&anio=<?= urldecode($anio) ?>">Editar</td>
                        <td>
                            <form action="borrar_pelicula.php" method="post">
                                <input type="hidden" name="codigo"
                                    value="<?= escapar($codigo) ?>">
                                <button type="submit">Borrar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <td rowspan="4">Total películas: <?= escapar((string)$total) ?></td>
            </tfoot>
        </table>
    <?php endif; ?>

    <br>

    <p><a href="./nueva_pelicula.php">Nueva pelicula</a></p>
</body>

</html>