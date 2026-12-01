<?php
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigoRecibido = $_POST['codigo'] ?? '';
    $tituloRecibido = $_POST['titulo'] ?? '';
    $directorRecibido = $_POST['director'] ?? '';
    $anioRecibido = $_POST['anio'] ?? '';

    $codigo = is_string($codigoRecibido) ? trim($codigoRecibido) : '';
    $titulo = is_string($tituloRecibido) ? trim($tituloRecibido) : '';
    $director = is_string($directorRecibido) ? trim($directorRecibido) : '';
    $anio = is_string($anioRecibido) ? trim($anioRecibido) : '';

    if ($codigo === '' || $titulo === '' || $director === '' || $anio === '') {
        $mensaje = 'Completa todos los campos';
    } elseif (filter_var($anio, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $mensaje = 'Año no es un número positivo. Cámbialo.';
    } else {
        $ruta = __DIR__ . '/peliculas/xml/peliculas.xml';
        $xml = simplexml_load_file($ruta);

        if ($xml === false) {
            exit('No se ha podido cargar el XML');
        }

        $existe = false;

        foreach ($xml->pelicula as $pelicula) {
            if ((string) $pelicula['codigo'] === $codigo) {
                $existe = true;
                $mensaje = 'Ya existe un libro con este código';
                break;
            }
        }

        if (!$existe) {
            $nuevaPelicula = $xml->addChild('pelicula');
            $nuevaPelicula->addAttribute('codigo', $codigo);
            $nuevaPelicula->addChild('titulo', $titulo);
            $nuevaPelicula->addChild('director', $director);
            $nuevaPelicula->addChild('anio', $anio);

            if ($xml->asXML($ruta) === false) {
                $mensaje = 'No se ha podido guardar la película';
            } else {
                header('Location: catalogo_peliculas.php');
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva película</title>
</head>

<body>
    <h1>Añadir película</h1>

    <form method="post">
        <p>
            <label for="codigo">Código: </label>
            <input type="text" id="codigo" name="codigo" required>
        </p>

        <p>
            <label for="titulo">Título: </label>
            <input type="text" id="titulo" name="titulo" required>
        </p>

        <p>
            <label for="director">Director: </label>
            <input type="text" id="director" name="director" required>
        </p>

        <p>
            <label for="anio">Año: </label>
            <input type="number" id="anio" name="anio" required>
        </p>

        <button type="submit">Guardar libro</button>
    </form>

    <?php if ($mensaje !== ''): ?>
        <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p><a href="./catalogo_peliculas.php">Volver al catálogo</a></p>
</body>

</html>