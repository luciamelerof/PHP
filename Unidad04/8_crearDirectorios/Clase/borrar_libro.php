<?php
$codigoRecibido = $_POST['codigo'] ?? '';

$codigo = is_string($codigoRecibido) ? $codigoRecibido : '';

if ($codigo === '') {
    exit('Falta el código del libro');
}

$ruta = __DIR__ . '/biblioteca/xml/libros.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido cargar el XML.');
}

$libroEncontrado = null;
$indiceEncontrado = null;
$i = 0;

foreach ($xml->libro as $libro) {
    if ((string) $libro['codigo'] === $codigo) {
        $libroEncontrado = $libro;
        $indiceEncontrado = $i;   // ahora sí es 0, 1, 2...
        break;
    }
    $i++;
}

if ($libroEncontrado === null) {
    exit('No se ha encontrado ningún libro');
}


if (($_POST['confirmar'] ?? '') === 'si') {
    unset($xml->libro[$indiceEncontrado]);

    if ($xml->asXML($ruta) === false) {
        exit('No se ha podido guardar el XML.');
    }

    header('Location: catalogo.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Confirmar borrado</title>
</head>

<body>
    <h1>Confirmar borrado</h1>

    <p>
        ¿Quieres borrar el libro
        <strong><?= htmlspecialchars((string) $libroEncontrado->titulo, ENT_QUOTES, 'UTF-8') ?></strong>
        (<?= htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') ?>)?
    </p>

    <form method="post">
        <input type="hidden" name="codigo"
            value="<?= htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" name="confirmar" value="si">Sí, borrar</button>
    </form>

    <p><a href="./catalogo.php">Cancelar</a></p>
</body>

</html>