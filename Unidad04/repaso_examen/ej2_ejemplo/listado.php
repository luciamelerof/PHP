<?php

declare(strict_types=1);

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$rutaXml = __DIR__ . '/datos/inscripciones.xml';
$inscripciones = [];

// Si el XML no existe todavía, simplemente no hay inscripciones
if (file_exists($rutaXml)) {
    $xml = simplexml_load_file($rutaXml);

    if ($xml === false) {
        http_response_code(500);
        exit('No se pudo cargar el XML');
    }

    // Paso cada nodo a un array de strings: así en el HTML no hay que castear
    foreach ($xml->inscripcion as $ins) {
        $inscripciones[] = [
            'id'        => (string) $ins['id'],
            'nombre'    => (string) $ins->nombre,
            'email'     => (string) $ins->email,
            'edad'      => (string) $ins->edad,
            'curso'     => (string) $ins->curso,
            'documento' => (string) $ins->documento,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de inscripciones</title>
</head>

<body>
    <h1>Inscripciones</h1>

    <?php if (($_GET['ok'] ?? '') === '1'): ?>
        <p>Inscripción completada</p>
    <?php endif; ?>

    <?php if (empty($inscripciones)): ?>
        <p>No hay inscripciones</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Edad</th>
                <th>Curso</th>
                <th>Documento</th>
            </tr>
            <?php foreach ($inscripciones as $i): ?>
                <tr>
                    <td><?= escapar($i['id']) ?></td>
                    <td><?= escapar($i['nombre']) ?></td>
                    <td><?= escapar($i['email']) ?></td>
                    <td><?= escapar($i['edad']) ?></td>
                    <td><?= escapar($i['curso']) ?></td>
                    <td><a href="subidas/<?= escapar($i['documento']) ?>" target="_blank">Ver</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p>Total: <?= count($inscripciones) ?> inscripciones</p>
    <?php endif; ?>

    <p><a href="inscripcion.php">Nueva inscripción</a></p>
</body>

</html>
