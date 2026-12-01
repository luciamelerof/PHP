<?php
$codigoRecibido = $_POST['codigo'] ?? '';

$codigo = is_string($codigoRecibido) ? trim($codigoRecibido) : '';

if ($codigo === '') {
    exit('Falta el código de la película');
}

$ruta = __DIR__ . '/peliculas/xml/peliculas.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido cargar el XML.');
}

$peliculaEncontrada = null;
$indiceEncontrado = null;
$i = 0;

foreach ($xml->pelicula as $pelicula) {
    if ((string)$pelicula['codigo'] === $codigo) {
        $peliculaEncontrada = $pelicula;
        $indiceEncontrado = $i;
        break;
    }

    $i++;
}

if ($peliculaEncontrada === null) {
    exit('No se ha encontrado ninguna película');
}

if (($_POST['confirmar'] ?? '') === 'si') {
    unset($xml->pelicula[$indiceEncontrado]);

    if ($xml->asXML($ruta) === false) {
        exit('No se ha podido guardar el xml.');
    }

    header('Location: catalogo_peliculas.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrar película</title>
</head>

<body>
    <h1>Confirmar borrado</h1>

    <p>
        ¿Quieres borrar la película
        <strong><?= htmlspecialchars((string) $peliculaEncontrada->titulo, ENT_QUOTES, 'UTF-8') ?></strong>
        (<?= htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') ?>)?
    </p>

    <form method="post">
        <input type="hidden" name="codigo" value="<?= htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit" name="confirmar" value="si">Confirmar</button>
    </form>

    <p><a href="./catalogo_peliculas.php">Cancelar (volver a catálogo)</a></p>
</body>

</html>