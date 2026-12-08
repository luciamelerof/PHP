<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

// ===== DELETE =====
// 1. Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

// 2. Id con formato correcto
$id = campoPost('id');

if (!idValido($id)) {
    http_response_code(400);
    exit('Id no válido');
}

// 3. Existe
$xml = cargarXml();
$indice = buscarIndice($xml, $id);

if ($indice === null) {
    http_response_code(404);
    exit('No existe la inscripción');
}

$ins = $xml->inscripcion[$indice];

// 4. Primera vez (desde el listado) → pido confirmación.
//    Segunda vez (botón "Sí, borrar") → llega confirmar=si y borro.
if (campoPost('confirmar') === 'si') {
    $documento = (string) $ins->documento;   // lo guardo ANTES de borrar el nodo

    unset($xml->inscripcion[$indice]);

    if (!guardarXml($xml)) {
        http_response_code(500);
        exit('No se pudo guardar el XML');
    }

    borrarDocumento($documento);

    header('Location: listado.php?ok=borrado', true, 303);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar borrado</title>
</head>

<body>
    <h1>Confirmar borrado</h1>

    <p>
        ¿Seguro que quieres borrar la inscripción de
        <strong><?= escapar((string) $ins->nombre) ?></strong>
        (<?= escapar($id) ?>)?
    </p>

    <form action="" method="post">
        <input type="hidden" name="id" value="<?= escapar($id) ?>">
        <button type="submit" name="confirmar" value="si">Sí, borrar</button>
    </form>

    <p><a href="listado.php">Cancelar</a></p>
</body>

</html>
