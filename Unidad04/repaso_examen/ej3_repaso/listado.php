<?php

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$ruta = __DIR__ . '/xml/alumnos.xml';
$xml = simplexml_load_file($ruta);

if ($xml === false) {
    exit('No se ha podido abrir el fichero.');
}

$contador = 0;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <?php if (count($xml->alumno) === 0): ?>
        <p>No hay alumnos en el catálogo</p>

    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Ciclo</th>
                    <th>Nota</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($xml->alumno as $alumno): ?>
                    <tr>
                        <td><?= escapar((string)$alumno['codigo']) ?></td>
                        <td><?= escapar((string)$alumno->nombre) ?></td>
                        <td><?= escapar((string)$alumno->ciclo) ?></td>
                        <td><?= escapar((string)$alumno->nota) ?></td>
                        <?php $contador++ ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <p>Total de alumnos: <?= $contador ?></p>

</body>

</html>