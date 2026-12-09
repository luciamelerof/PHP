<?php

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$errores = [];

$nombre = $email = $telefono = $experiencia = $ciclo = $motivo = $extension = '';

$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $experiencia = $_POST['experiencia'] ?? '';
    $ciclo = $_POST['ciclo'] ?? '';
    $motivo = $_POST['motivo'] ?? '';
    $archivo = $_FILES['archivo'] ?? null;

    $nombre = is_string($nombre) ? trim($nombre) : '';
    $email = is_string($email) ? trim($email) : '';
    $telefono = is_string($telefono) ? trim($telefono) : '';
    $experiencia = is_string($experiencia) ? trim($experiencia) : '';
    $ciclo = is_string($ciclo) ? trim($ciclo) : '';
    $motivo = is_string($motivo) ? trim($motivo) : '';

    if ($nombre === '') {
        $errores[] = 'Nombre vacío';
    }

    if (mb_strlen($nombre) > 60) {
        $errores[] = 'Longitud de nombre inválida (máx. 60 caracteres)';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errores[] = 'Formato de email inválido';
    }

    if (filter_var($telefono, FILTER_VALIDATE_REGEXP, ['options' => ['regexp' => '/^\d{9}$/']]) === false) {
        $errores[] = 'El teléfono debe tener 9 caracteres';
    }

    if (filter_var($experiencia, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 40]]) === false) {
        $errores[]  = 'La experiencia debe ser un número entero entre 0-40';
    }

    $permitidos  = ['smr', 'daw', 'dam'];
    if (!in_array($ciclo, $permitidos, true)) {
        $errores[] = 'Se debe seleccionar un ciclo';
    }

    if (mb_strlen($motivo) > 200) {
        $errores[] = 'El motivo no puede tener más de 200 caracteres';
    }

    // Archivo
    if (
        !is_array($archivo) ||
        !isset($archivo['tmp_name'], $archivo['error'], $archivo['size']) ||
        !is_int($archivo['size']) ||
        !is_int($archivo['error']) ||
        !is_string($archivo['tmp_name'])
    ) {
        $errores[] = 'Error al cargar el archivo';
    } elseif ($archivo['error'] !== UPLOAD_ERR_OK) {
        $errores[] = 'No se ha podido cargar el archivo';
    } elseif ($archivo['size'] <= 0 || $archivo['size'] > 2 * 1024 * 1024) {
        $errores[] = 'Tamaño de archivo inválido (máx 2MB)';
    } elseif (!is_uploaded_file($archivo['tmp_name'])) {
        $errores[] = 'Ha habido un error al cargar el archivo';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipo = $finfo->file($archivo['tmp_name']);

        if ($tipo === 'application/pdf') {
            $extension = '.pdf';
        } elseif ($tipo === 'image/png') {
            $extension = '.png';
        } else {
            $errores[] = 'Solo se permiten PDF y PNG';
        }
    }

    if (empty($errores)) {
        $directorio = __DIR__ . '/subidas';

        if (!is_dir($directorio) || !is_writable($directorio)) {
            $errores[] = 'El almacenamiento no está disponible';
        } else {
            $nombreArchivo = bin2hex(random_bytes(16)) . $extension;
            $destino = $directorio . DIRECTORY_SEPARATOR . $nombreArchivo;

            if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
                $errores[] = 'No se ha podido guardar el archivo';
            } else {
                $ok = true;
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
    <title>Ejercicio ficheros + forms</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <?php if (!empty($errores)): ?>
        <h1>Lista de errores</h1>
        <h3>No se ha podido mandar el formulario. Aquí tus errores: </h3>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= escapar($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($ok): ?>
        <p>Se ha enviado correctamente. Gracias, <?= escapar($nombre) ?></p>
    <?php endif; ?>

    <form id="form" name="form" method="post" enctype="multipart/form-data">
        <label for="nombre">Nombre: </label>
        <input type="text" id="nombre" name="nombre" value="<?= escapar($nombre) ?>">

        <br>

        <label for="email">Email: </label>
        <input type="email" id="email" name="email" value="<?= escapar($email) ?>">

        <br>

        <label for="telefono">Teléfono: </label>
        <input type="text" id="telefono" name="telefono" value="<?= escapar($telefono) ?>">

        <br>

        <label for="experiencia">Experiencia (número de años exacto): </label>
        <input type="text" id="experiencia" name="experiencia" value="<?= escapar($experiencia) ?>">

        <br>

        <fieldset>
            <legend>Ciclo</legend>
            <select id="ciclo" name="ciclo">
                <option value="smr" <?= $ciclo === 'smr' ? 'selected' : '' ?>>SMR
                <option value="daw" <?= $ciclo === 'daw' ? 'selected' : '' ?>>DAW
                <option value="dam" <?= $ciclo === 'dam' ? 'selected' : '' ?>>DAM
            </select>
        </fieldset>

        <br>

        <fieldset>
            <legend>Motivo</legend>
            <textarea id="motivo" name="motivo" rows="8" cols="15" placeholder="Explique resumidamente su motivo"><?= escapar($motivo) ?></textarea>
        </fieldset>

        <br>

        <label for="archivo">Currículum: </label>
        <input type="file" id="archivo" name="archivo" accept=".pdf, .png">

        <br>

        <button type="submit" id="enviar" name="enviar">Enviar</button>
    </form>
</body>

</html>