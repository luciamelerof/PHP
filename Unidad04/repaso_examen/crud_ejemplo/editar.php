<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

// ===== UPDATE =====
// El id llega por GET la primera vez (enlace) y por POST (hidden) al guardar
$idRecibido = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = is_string($idRecibido) ? trim($idRecibido) : '';

if (!idValido($id)) {
    http_response_code(400);
    exit('Id no válido');
}

$xml = cargarXml();
$indice = buscarIndice($xml, $id);

if ($indice === null) {
    http_response_code(404);
    exit('No existe la inscripción');
}

$ins = $xml->inscripcion[$indice];   // el nodo que voy a editar

// Valores iniciales: los que ya tiene en el XML (formulario relleno)
$nombre = (string) $ins->nombre;
$email  = (string) $ins->email;
$edad   = (string) $ins->edad;
$curso  = (string) $ins->curso;
$documentoActual = (string) $ins->documento;

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Recuperar y normalizar (machaco los valores iniciales con lo enviado)
    $nombre = campoPost('nombre');
    $email  = campoPost('email');
    $edad   = campoPost('edad');
    $curso  = campoPost('curso');

    // 2. Validar. Al editar, el archivo es OPCIONAL (si no suben, se queda el viejo)
    $errores = validarCampos($nombre, $email, $edad, $curso);

    [$erroresDoc, $extension] = validarDocumento($_FILES['documento'] ?? null, false);
    $errores = array_merge($errores, $erroresDoc);

    // 3. Email repetido en OTRA inscripción (excluyo la mía)
    if (empty($errores) && emailRepetido($xml, $email, $id)) {
        $errores[] = 'Ese email ya está inscrito.';
    }

    // 4. Guardar cambios
    if (empty($errores)) {
        $nuevoFichero = '';

        // ¿Han subido un archivo nuevo? ($extension solo tiene valor si sí)
        if ($extension !== '') {
            $nuevoFichero = moverDocumento($_FILES['documento'], $extension) ?? '';

            if ($nuevoFichero === '') {
                $errores[] = 'No se ha podido guardar el archivo.';
            }
        }

        if (empty($errores)) {
            // Asignar = modificar el nodo
            $ins->nombre = $nombre;
            $ins->email  = $email;
            $ins->edad   = $edad;
            $ins->curso  = $curso;

            if ($nuevoFichero !== '') {
                $ins->documento = $nuevoFichero;
            }

            if (!guardarXml($xml)) {
                borrarDocumento($nuevoFichero);
                $errores[] = 'No se pudieron guardar los cambios.';
            } else {
                // Solo cuando el XML ya está guardado, borro el archivo viejo
                if ($nuevoFichero !== '') {
                    borrarDocumento($documentoActual);
                }
                header('Location: listado.php?ok=editado', true, 303);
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
    <title>Editar inscripción</title>
</head>

<body>
    <h1>Editar inscripción <?= escapar($id) ?></h1>

    <?php if (!empty($errores)): ?>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= escapar($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <!-- El id viaja oculto para saber qué inscripción guardar -->
        <input type="hidden" name="id" value="<?= escapar($id) ?>">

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
                <?php foreach (CURSOS as $valor => $texto): ?>
                    <option value="<?= escapar($valor) ?>" <?= $curso === $valor ? 'selected' : '' ?>>
                        <?= escapar($texto) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            Documento actual:
            <a href="subidas/<?= escapar($documentoActual) ?>" target="_blank">Ver</a>
        </p>
        <p>
            <label for="documento">Cambiar documento (opcional, PNG o PDF, máx. 2 MB):</label>
            <input type="file" id="documento" name="documento" accept=".png,.pdf">
        </p>
        <button type="submit">Guardar cambios</button>
    </form>

    <p><a href="listado.php">Cancelar</a></p>
</body>

</html>
