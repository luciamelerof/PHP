<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

// ===== READ =====
$xml = cargarXml();

// Filtro por curso (GET). Si no es un curso válido, se muestran todos.
$filtroRecibido = $_GET['curso'] ?? '';
$filtro = is_string($filtroRecibido) && array_key_exists($filtroRecibido, CURSOS) ? $filtroRecibido : '';

$inscripciones = [];

foreach ($xml->inscripcion as $ins) {
    if ($filtro !== '' && (string) $ins->curso !== $filtro) {
        continue;
    }

    $inscripciones[] = [
        'id'        => (string) $ins['id'],
        'nombre'    => (string) $ins->nombre,
        'email'     => (string) $ins->email,
        'edad'      => (string) $ins->edad,
        'curso'     => (string) $ins->curso,
        'documento' => (string) $ins->documento,
    ];
}

// Mensaje tras crear / editar / borrar
$mensajes = [
    'creado'  => 'Inscripción creada.',
    'editado' => 'Inscripción actualizada.',
    'borrado' => 'Inscripción borrada.',
];
$okRecibido = $_GET['ok'] ?? '';
$mensaje = is_string($okRecibido) ? ($mensajes[$okRecibido] ?? '') : '';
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

    <?php if ($mensaje !== ''): ?>
        <p><strong><?= escapar($mensaje) ?></strong></p>
    <?php endif; ?>

    <p><a href="crear.php">+ Nueva inscripción</a></p>

    <!-- Filtro: formulario GET que se envía a esta misma página -->
    <form action="" method="get">
        <label for="curso">Filtrar por curso:</label>
        <select id="curso" name="curso">
            <option value="">Todos</option>
            <?php foreach (CURSOS as $valor => $texto): ?>
                <option value="<?= escapar($valor) ?>" <?= $filtro === $valor ? 'selected' : '' ?>>
                    <?= escapar($texto) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrar</button>
    </form>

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
                <th>Acciones</th>
            </tr>
            <?php foreach ($inscripciones as $i): ?>
                <tr>
                    <td><?= escapar($i['id']) ?></td>
                    <td><?= escapar($i['nombre']) ?></td>
                    <td><?= escapar($i['email']) ?></td>
                    <td><?= escapar($i['edad']) ?></td>
                    <td><?= escapar(CURSOS[$i['curso']] ?? $i['curso']) ?></td>
                    <td><a href="subidas/<?= escapar($i['documento']) ?>" target="_blank">Ver</a></td>
                    <td>
                        <!-- Editar: enlace GET (solo muestra un formulario, no cambia nada) -->
                        <a href="editar.php?id=<?= escapar($i['id']) ?>">Editar</a>

                        <!-- Borrar: SIEMPRE por POST, nunca con un enlace -->
                        <form action="borrar.php" method="post" style="display:inline">
                            <input type="hidden" name="id" value="<?= escapar($i['id']) ?>">
                            <button type="submit">Borrar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p>Total: <?= count($inscripciones) ?> inscripciones</p>
    <?php endif; ?>
</body>

</html>
