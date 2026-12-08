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
    // ===== 1. Recuperar y normalizar =====
    $nombreRecibido = $_POST['nombre'] ?? '';
    $emailRecibido  = $_POST['email'] ?? '';
    $edadRecibida   = $_POST['edad'] ?? '';
    $cursoRecibido  = $_POST['curso'] ?? '';
    $documento      = $_FILES['documento'] ?? null;

    $nombre = is_string($nombreRecibido) ? trim($nombreRecibido) : '';
    $email  = is_string($emailRecibido) ? trim($emailRecibido) : '';
    $edad   = is_string($edadRecibida) ? trim($edadRecibida) : '';
    $curso  = is_string($cursoRecibido) ? trim($cursoRecibido) : '';

    // ===== 2. Validar campos =====
    if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 60) {
        $errores[] = 'Nombre inválido (2-60 caracteres).';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errores[] = 'Email con formato inválido.';
    }

    if (filter_var($edad, FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 99]]) === false) {
        $errores[] = 'Edad inválida (16-99).';
    }

    if (!in_array($curso, ['php', 'javascript', 'java'], true)) {
        $errores[] = 'Selecciona un curso válido.';
    }

    // ===== 3. Validar archivo =====
    $permitidos = [
        'image/png'       => 'png',
        'application/pdf' => 'pdf',
    ];

    if (
        !is_array($documento)
        || !isset($documento['error'], $documento['size'], $documento['tmp_name'])
        || !is_int($documento['error'])
        || !is_int($documento['size'])
        || !is_string($documento['tmp_name'])
    ) {
        $errores[] = 'No se ha recibido un archivo válido.';
    } elseif ($documento['error'] === UPLOAD_ERR_NO_FILE) {
        $errores[] = 'Debes adjuntar un archivo.';
    } elseif ($documento['error'] !== UPLOAD_ERR_OK) {
        $errores[] = 'Fallo en la subida.';
    } elseif ($documento['size'] <= 0 || $documento['size'] > 2 * 1024 * 1024) {
        $errores[] = 'El archivo debe pesar como máximo 2 MB.';
    } elseif (!is_uploaded_file($documento['tmp_name'])) {
        $errores[] = 'El archivo no tiene un origen válido.';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($documento['tmp_name']);

        if (!isset($permitidos[$mime])) {
            $errores[] = 'Solo se admiten archivos PNG o PDF.';
        } else {
            $extension = $permitidos[$mime];
        }
    }

    // ===== 4. Preparar el XML (solo si todo lo anterior es correcto) =====
    if (empty($errores)) {
        $dirDatos = __DIR__ . '/datos';
        $rutaXml  = $dirDatos . '/inscripciones.xml';

        if (!is_dir($dirDatos) && !mkdir($dirDatos, 0750, true) && !is_dir($dirDatos)) {
            $errores[] = 'No se pudo crear la carpeta de datos.';
        } else {
            // Si no existe el XML, lo creo vacío con la raíz
            if (!file_exists($rutaXml)) {
                $vacio = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><inscripciones></inscripciones>');
                $vacio->asXML($rutaXml);
            }

            $xml = simplexml_load_file($rutaXml);

            if ($xml === false) {
                $errores[] = 'No se pudo cargar el XML.';
            } else {
                // ¿Email repetido?
                foreach ($xml->inscripcion as $ins) {
                    if ((string) $ins->email === $email) {
                        $errores[] = 'Ese email ya está inscrito.';
                        break;
                    }
                }
            }
        }
    }

    // ===== 5. Guardar archivo + nodo XML =====
    if (empty($errores)) {
        $dirSubidas = __DIR__ . '/subidas';

        if (!is_dir($dirSubidas) && !mkdir($dirSubidas, 0750, true) && !is_dir($dirSubidas)) {
            $errores[] = 'No se pudo crear la carpeta de subidas.';
        } elseif (!is_writable($dirSubidas)) {
            $errores[] = 'Almacenamiento no disponible.';
        } else {
            $nombreFichero = bin2hex(random_bytes(16)) . '.' . $extension;
            $destino = $dirSubidas . DIRECTORY_SEPARATOR . $nombreFichero;

            if (!move_uploaded_file($documento['tmp_name'], $destino)) {
                $errores[] = 'No se ha podido guardar el archivo.';
            } else {
                // Id automático: I001, I002...
                $max = 0;
                foreach ($xml->inscripcion as $ins) {
                    $num = (int) substr((string) $ins['id'], 1);
                    if ($num > $max) {
                        $max = $num;
                    }
                }
                $id = 'I' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);

                // Nuevo nodo: hijos ASIGNADOS (así "Tom & Jerry" no da warning)
                $nueva = $xml->addChild('inscripcion');
                $nueva->addAttribute('id', $id);
                $nueva->nombre    = $nombre;
                $nueva->email     = $email;
                $nueva->edad      = $edad;
                $nueva->curso     = $curso;
                $nueva->documento = $nombreFichero;

                if ($xml->asXML($rutaXml) === false) {
                    unlink($destino);   // no dejo un archivo huérfano
                    $errores[] = 'No se pudo guardar la inscripción.';
                } else {
                    header('Location: listado.php?ok=1', true, 303);
                    exit;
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
    <title>Inscripción</title>
</head>

<body>
    <h1>Inscripción a un curso</h1>

    <?php if (!empty($errores)): ?>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= escapar($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <p>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?= escapar($nombre) ?>">
        </p>
        <p>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= escapar($email) ?>">
        </p>
        <p>
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad" value="<?= escapar($edad) ?>">
        </p>
        <p>
            <label for="curso">Curso:</label>
            <select id="curso" name="curso">
                <option value="">-- Elige --</option>
                <option value="php" <?= $curso === 'php' ? 'selected' : '' ?>>PHP</option>
                <option value="javascript" <?= $curso === 'javascript' ? 'selected' : '' ?>>JavaScript</option>
                <option value="java" <?= $curso === 'java' ? 'selected' : '' ?>>Java</option>
            </select>
        </p>
        <p>
            <label for="documento">Documento (PNG o PDF, máx. 2 MB):</label>
            <input type="file" id="documento" name="documento" accept=".png,.pdf">
        </p>
        <button type="submit">Inscribirme</button>
    </form>

    <p><a href="listado.php">Ver inscripciones</a></p>
</body>

</html>
