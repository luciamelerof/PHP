<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

// ===== CREATE =====
$errores = [];
$nombre = $email = $edad = $curso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Recuperar y normalizar
    $nombre = campoPost('nombre');
    $email  = campoPost('email');
    $edad   = campoPost('edad');
    $curso  = campoPost('curso');

    // 2. Validar campos y archivo (obligatorio al crear)
    $errores = validarCampos($nombre, $email, $edad, $curso);

    [$erroresDoc, $extension] = validarDocumento($_FILES['documento'] ?? null, true);
    $errores = array_merge($errores, $erroresDoc);

    // 3. Email repetido
    if (empty($errores)) {
        $xml = cargarXml();

        if (emailRepetido($xml, $email)) {
            $errores[] = 'Ese email ya está inscrito.';
        }
    }

    // 4. Mover archivo + crear nodo + guardar
    if (empty($errores)) {
        $nombreFichero = moverDocumento($_FILES['documento'], $extension);

        if ($nombreFichero === null) {
            $errores[] = 'No se ha podido guardar el archivo.';
        } else {
            $nueva = $xml->addChild('inscripcion');
            $nueva->addAttribute('id', siguienteId($xml));
            $nueva->nombre    = $nombre;     // asignar, NO addChild('nombre', ...)
            $nueva->email     = $email;
            $nueva->edad      = $edad;
            $nueva->curso     = $curso;
            $nueva->documento = $nombreFichero;

            if (!guardarXml($xml)) {
                borrarDocumento($nombreFichero);   // no dejo archivos huérfanos
                $errores[] = 'No se pudo guardar la inscripción.';
            } else {
                header('Location: listado.php?ok=creado', true, 303);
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
    <title>Nueva inscripción</title>
</head>

<body>
    <h1>Nueva inscripción</h1>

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
                <?php foreach (CURSOS as $valor => $texto): ?>
                    <option value="<?= escapar($valor) ?>" <?= $curso === $valor ? 'selected' : '' ?>>
                        <?= escapar($texto) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="documento">Documento (PNG o PDF, máx. 2 MB):</label>
            <input type="file" id="documento" name="documento" accept=".png,.pdf">
        </p>
        <button type="submit">Inscribirme</button>
    </form>

    <p><a href="listado.php">Volver al listado</a></p>
</body>

</html>
