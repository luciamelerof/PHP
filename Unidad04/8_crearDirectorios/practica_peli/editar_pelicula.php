<?php
$ruta = __DIR__ . '/peliculas/xml/peliculas.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido abrir el fichero');
}

$codigo = $_GET['codigo'] ?? '';

if (!is_string($codigo) || $codigo === '') {
    exit('No hay ningún libro con ese código');
}

$peliculaEncontrada = null;

foreach ($xml->pelicula as $pelicula) {
    if ((string)$pelicula['codigo'] === $codigo) {
        $peliculaEncontrada = $pelicula;
        break;
    }
}

if ($peliculaEncontrada === null) {
    exit('No existe ninguna película con ese código');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tituloNuevo = trim($_POST['titulo']) ?? '';
    $directorNuevo = trim($_POST['director']) ?? '';
    $anioNuevo = trim($_POST['anio']) ?? '';

    if ($tituloNuevo === '' || $directorNuevo === '' || $anioNuevo === '') {
        $error = 'Hay campos vacíos';
    } else {
        $peliculaEncontrada->titulo = $tituloNuevo;
        $peliculaEncontrada->director = $directorNuevo;
        $peliculaEncontrada->anio = $anioNuevo;

        if ($xml->asXML($ruta) === false) {
            exit('No se ha podido guardar la película');
        }

        header('Location: catalogo_peliculas.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar película</title>
</head>

<body>
    <form method="post">

        <?php if ($error !== ''): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <p>
            <label for="titulo">Título: </label>
            <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars((string)$peliculaEncontrada->titulo) ?>" required>
        </p>

        <p>
            <label for="director">Director: </label>
            <input type="text" id="director" name="director" value="<?= htmlspecialchars((string)$peliculaEncontrada->director) ?>" required>
        </p>

        <p>
            <label for="anio">Año: </label>
            <input type="text" id="anio" name="anio" value="<?= htmlspecialchars((string)$peliculaEncontrada->anio) ?>" required>
        </p>

        <button type="submit">Guardar</button>

        <br>

        <a href="./catalogo_peliculas.php">Volver al catálogo</a>
    </form>

</body>

</html>