<?php
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigoRecibido = $_POST['codigo'] ?? '';
    $tituloRecibido = $_POST['titulo'] ?? '';
    $autorRecibido = $_POST['autor'] ?? '';

    $codigo = is_string($codigoRecibido) ? trim($codigoRecibido) : '';
    $titulo = is_string($tituloRecibido) ? trim($tituloRecibido) : '';
    $autor = is_string($autorRecibido) ? trim($autorRecibido) : '';

    if ($codigo === '' || $titulo === '' || $autor === '') {
        $mensaje = 'Completa todos los campos.';
    } else {
        $ruta = __DIR__ . '/biblioteca/xml/libros.xml';
        $xml = simplexml_load_file($ruta);

        if ($xml === false) {
            exit('No se ha podido cargar el XML');
        }

        $existe = false;

        foreach ($xml->libro as $libro) {
            if ((string) $libro['codigo'] === $codigo) {
                $existe = true;
                $mensaje = 'Ya existe el libro con ese código';
                break;
            }
        }

        if (!$existe) {
            $nuevoLibro = $xml->addChild('libro');
            $nuevoLibro->addAttribute('codigo', $codigo);
            $nuevoLibro->addChild('titulo', $titulo);
            $nuevoLibro->addChild('autor', $autor);

            // Añadimos el nuevo libro
            if ($xml->asXML($ruta) === false) {
                $mensaje = 'No se ha podido guardar el libro';
            } else {
                header('Location: catalogo.php');
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo libro</title>
</head>

<body>
    <h1>Añadir libro</h1>

    <form method="post">
        <p>
            <label for="codigo">Código</label>
            <input type="text" id="codigo" name="codigo" required>
        </p>
        <p>
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" required>
        </p>
        <p>
            <label for="autor">Autor</label>
            <input type="text" id="autor" name="autor" required>
        </p>
        <button type="submit">Guardar libro</button>
    </form>

    <?php if ($mensaje !== ''): ?>
        <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p><a href="catalogo.php">Volver al catálogo</a></p>
</body>

</html>