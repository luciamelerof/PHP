<?php

declare(strict_types=1);

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$errores = [];
$nombre = $email = $edad = $curso = '';
$extension = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreRecibido = $_POST['nombre'] ?? '';
    $emailRecibido = $_POST['email'] ?? '';
    $edadRecibida = $_POST['edad'] ?? '';
    $cursoRecibido = $_POST['curso'] ?? '';
    $documento = $_FILES['documento'] ?? '';

    $nombre = is_string($nombreRecibido) ? trim($nombreRecibido) : '';
    $email = is_string($emailRecibido) ? trim($emailRecibido) : '';
    $edad = is_string($edadRecibida) ? trim($edadRecibida) : '';
    $curso = is_string($cursoRecibido) ? trim($cursoRecibido) : '';

    if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 60) {
        array_push($errores, 'Nombre inválido (2-60 caracteres)');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        array_push($errores, 'Email con formato inválido');
    }

    if (!filter_var($edad, FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 99]])) {
        array_push($errores, 'Edad inválida (Disponible: 16 - 99 años)');
    }

    $cursosValidos = ['php', 'javascript', 'java'];

    if (!in_array($curso, $cursosValidos, true)) {
        array_push($errores, 'Selecciona un curso válido');
    }

    // DOCS

    $permitidos = [
        'image/png' => 'png',
        'application/pdf' => 'pdf',
    ];

    if (!is_array($documento) || !isset($documento['error'], $documento['size'], $documento['tmp_name']) || !is_int($documento['error']) || !is_int($documento['size']) || !is_string($documento['tmp_name'])) {
        array_push($errores, 'No se ha recibido un archivo válido');
    } elseif ($documento['error'] === UPLOAD_ERR_NO_FILE) {
        array_push($errores, 'Debes adjuntar un archivo');
    } elseif ($documento['error'] !== UPLOAD_ERR_OK) {
        array_push($errores, 'Fallo en la subida');
    } elseif ($documento['size'] <= 0 || $documento['size'] > 2 * 1024 * 1024) {
        array_push($errores, 'Tamaño de archivo inválido');
    } elseif (!is_uploaded_file($documento['tmp_name'])) {
        array_push($errores, 'El archivo no tiene origen válido');
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($documento['tmp_name']);

        if (!isset($permitidos[$mime])) {
            array_push($errores, 'Tipo de archivo inválido, solo PNG o PDF');
        } else {
            $extension = $permitidos[$mime];
        }
    }

    if (empty($errores)) {
        $directorio = __DIR__ . '/subidas';

        if (!is_dir($directorio) && !mkdir($directorio, 0750, true) && !is_dir($directorio)) {
            array_push($errores, 'No se pudo crear la carpeta de subidas');
        } elseif (!is_writable($directorio)) {
            array_push($errores, 'Almacenamiento no disponible');
        } else {
            $nombreFichero = bin2hex(random_bytes(16)) . '.' . $extension;
            $destino = $directorio . DIRECTORY_SEPARATOR . $nombreFichero;

            if (!move_uploaded_file($documento['tmp_name'], $destino)) {
                array_push($errores, 'No se ha podido guardar el archivo');
            } else {
                header('Location: inscripcion.php?ok=1', true, 303);
                exit;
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
    <title>Ejercicio 1 - Repaso</title>
</head>

<body>
    <?php if (($_GET['ok'] ?? '') === '1'): ?>
        <p>Inscripción completada</p>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= escapar($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="nombre">Nombre: </label>
        <input type="text" id="nombre" name="nombre" value="<?= escapar($nombre) ?>">

        <br>

        <label for="email">Email: </label>
        <input type="email" id="email" name="email" value="<?= escapar($email) ?>">

        <br>

        <label for="edad">Edad: </label>
        <input type="text" id="edad" name="edad" value="<?= escapar($edad) ?>">

        <fieldset>
            <legend>Curso</legend>
            <select name="curso">
                <option value="">ELIGE</option>
                <option value="php" <?= $curso === 'php' ? 'selected' : '' ?>>PHP</option>
                <option value="javascript" <?= $curso === 'javascript' ? 'selected' : '' ?>>javascript</option>
                <option value="java" <?= $curso === 'java' ? 'selected' : '' ?>>java</option>
            </select>
        </fieldset>

        <br>

        <label for="documento">Documento: </label>
        <input type="file" id="documento" name="documento" accept=".png, .pdf">

        <br>
        
        <button type="submit" name="enviar">Enviar</button>
    </form>
</body>

</html>