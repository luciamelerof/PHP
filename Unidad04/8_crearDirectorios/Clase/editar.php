<?php
// Este está regular, mirarlo mejor en /practica_peli/editar_pelicula.php
$ruta = __DIR__ . '/biblioteca/xml/libros.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido abrir el fichero');
}

// Variable que paso de catalogo a editar.php
// Post cuando vengo del FORM de abajo, y post de cuando vengo de editar.php
$codigoRecibido = $_GET['codigo'] ?? '';
$tituloRecibido = $_GET['titulo'] ?? '';
$autorRecibido = $_GET['autor'] ?? '';

if (!is_string($codigoRecibido) || $codigoRecibido === '') {
    exit('No hay ningún libro con ese código');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // tituloActualizar y autorActualizar = name del form de las variables
    $codigoNuevo = $_POST['codigoActualizar'] ?? '';
    $tituloRecibido = $_POST['tituloActualizar'] ?? '';
    $autorRecibido = $_POST['autorActualizar'] ?? '';

    if ($tituloRecibido === '' || $autorRecibido === '' || $codigoNuevo === '') {
        exit('El título o el autor no pueden estar vacíos');
    } else {
        $libroEncontrado = null;
        foreach ($xml->libro as $libro) {
            if ((string)$libro['codigo'] ===  $codigoRecibido) {
                $libroEncontrado = $libro;
                break;
            }
        }

        if ($codigoNuevo !== $codigoRecibido) {
            foreach ($xml->libro as $libro) {
                if ((string)$libro['codigo'] === $codigoNuevo) {
                    exit('Ya existe un libro con ese código');
                }
            }
        }

        if ($libroEncontrado === null) {
            exit('No hay ningún libro con ese código');
        }

        $libroEncontrado->titulo = $tituloRecibido;
        $libroEncontrado->autor = $autorRecibido;
        $libroEncontrado['codigo'] = $codigoNuevo;

        if ($xml->asXML($ruta) === false) {
            exit('No se ha podido guardar el libro');
        }

        header('Location: catalogo.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>

<body>
    <h1>Editar libro</h1>
    <form action="" method="post">
        <p>Código: <input type="text" id="codigoActualizar" name="codigoActualizar" value="<?= htmlspecialchars($codigoRecibido, ENT_QUOTES, 'UTF-8')  ?>"></p>
        <p>Título: <input type="text" id="tituloActualizar" name="tituloActualizar" value="<?= htmlspecialchars($tituloRecibido, ENT_QUOTES, 'UTF-8')  ?>"></p>
        <p>Autor: <input type="text" id="autorActualizar" name="autorActualizar" value="<?= htmlspecialchars($autorRecibido, ENT_QUOTES, 'UTF-8')  ?>"></p>

        <button type="submit">Guardar</button>
        <br><br>
        <a href="catalogo.php">Volver</a>
    </form>
</body>

</html>