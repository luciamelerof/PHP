<?php
function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$errores = [];
$correctos = false;

$nombre = $edad = $actividad = $extension = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $edad = $_POST['edad'] ?? '';
    $actividad = $_POST['actividad'] ?? '';

    $nombre = is_string($nombre) ? trim($nombre) : '';
    $edad = is_string($edad) ? trim($edad) : '';
    $actividad = is_string($actividad) ? trim($actividad) : '';

    if ($nombre === '') {
        $errores[] = 'El nombre no puede estar vacío';
    }

    if (mb_strlen($nombre) > 50) {
        $errores[] = 'Longitud de nombre inválida (> 50 caracteres)';
    }

    if (filter_var($edad, FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 99]]) === false) {
        $errores[] = 'Edad inválida';
    }

    $permitidas = ['charla', 'taller', 'visita'];

    if (!in_array($actividad, $permitidas, true)) {
        $errores[] = 'Actividad inválida';
    }

    $archivo = $_FILES['archivo'] ?? null;

    if (
        !is_array($archivo) ||
        !isset($archivo['size'], $archivo['tmp_name'], $archivo['error']) ||
        !is_int($archivo['size']) ||
        !is_int($archivo['error']) ||
        !is_string($archivo['tmp_name'])
    ) {
        $errores[] = 'Subida de archivo incorrecta';
    } elseif ($archivo['error'] !== UPLOAD_ERR_OK) {
        $errores[] = 'No se ha podido subir el archivo';
    } elseif ($archivo['size'] <= 0 || $archivo['size'] > 2 * 1024 * 1024) {
        $errores[] = 'Tamaño de archivo inválido';
    } elseif (!is_uploaded_file($archivo['tmp_name'])) {
        $errores[] = 'El archivo no tiene origen válido';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipo = $finfo->file($archivo['tmp_name']);

        if ($tipo === 'application/pdf') {
            $extension = '.pdf';
        } elseif ($tipo === 'image/png') {
            $extension = '.png';
        } else {
            $errores[] = 'Solo se permiten PDFs y PNGs';
        }

        if (empty($errores)) {
            $directorio = __DIR__ . '/subidas';

            if (!is_dir($directorio) || !is_writable($directorio)) {
                $errores[] = 'El almacenamiento no está disponible';
            } else {
                $nombreFichero = bin2hex(random_bytes(16)) . $extension;
                $destino = $directorio . DIRECTORY_SEPARATOR . $nombreFichero;

                if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
                    $errores[] = 'No se ha podido guardar el archivo';
                } else {
                    $correctos = true;
                }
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
    <title>Actividad pequeña de repaso</title>
</head>

<body>
    <h1>Apúntate a una actividad</h1>

    <?php if (!empty($errores)): ?>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= escapar($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($correctos): ?>
        <p>Te has apuntado, <?= escapar($nombre) ?></p>
    <?php endif; ?>

    <form id='form' action='' method='post' enctype="multipart/form-data">
        <label for='nombre'>Nombre: </label>
        <input type='text' id='nombre' name="nombre" value="<?= escapar($nombre) ?>">

        <br>

        <label for='edad'>Edad: </label>
        <input type='text' id='edad' name="edad" value="<?= escapar($edad) ?>">

        <br>

        <fieldset>
            <legend>Actividad</legend>
            <select id='select' name="actividad">
                <option value='charla' <?= $actividad === 'charla' ? 'selected' : '' ?>>Charla
                <option value='taller' <?= $actividad === 'taller' ? 'selected' : '' ?>>Taller
                <option value='visita' <?= $actividad === 'visita' ? 'selected' : '' ?>>Visita
            </select>
        </fieldset>

        <label for="archivo">Archivo</label>
        <input type="file" id="archivo" name="archivo" accept=".png, .pdf">

        <br>

        <button type="submit" name="enviar">Enviar formulario</button>
    </form>

</body>

</html>