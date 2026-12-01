<?php

declare(strict_types=1);

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$ruta = __DIR__ . '/biblioteca/xml/libros.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido abrir el fichero');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo</title>
</head>

<body>
    <h1>Catálogo</h1>

    <?php if (count($xml->libro) === 0): ?>
        <p>No hay libros en el catálogo.</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Acción</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($xml->libro as $libro): ?>
                    <?php
                    // Castear a string: son objetos SimpleXMLElement
                    $codigo = (string)$libro['codigo'];
                    $titulo = (string)$libro->titulo;
                    $autor  = (string)$libro->autor;
                    ?>
                    <tr>
                        <td><?= escapar($codigo) ?></td>
                        <td><?= escapar($titulo) ?></td>
                        <td><?= escapar($autor) ?></td>
                        <td>
                            <a href="editar.php?codigo=<?= urlencode($codigo) ?>&titulo=<?= urlencode($titulo) ?>&autor=<?= urlencode($autor) ?>">Editar</a>

                            <!-- Borrar siempre por POST -->

                        </td>
                        <td>
                            <form action="borrar_libro.php" method="post">
                                <input type="hidden" name="codigo"
                                    value="<?= htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit">Borrar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <br>

    <p><a href="./crear_libro.php"> Nuevo libro</a></p>
</body>

</html>