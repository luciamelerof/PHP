<?php
function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$ruta = __DIR__ .  '/xml/alumnos.xml';
$xml = simplexml_load_file($ruta);
$codigo = $nombre = $ciclo = $nota = '';

if ($xml === false) {
    exit('No se ha encontrado el fichero');
}
  


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear nuevo</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <form action="" method="post" name="form" id="form">
        <label for="codigo">Código: </label>
        <input type="text" id="codigo" name="codigo" value="<?= escapar($codigo) ?>">

        <br>

        <label for="nombre">Nombre: </label>
        <input type="text" id="nombre" name="nombre" value="<?= escapar($nombre) ?>">

        <br>

        <fieldset>
            <legend>Ciclo</legend>
            <select id="ciclo" name="ciclo">
                <option value="smr">
            </select>
        </fieldset>
    </form>
</body>

</html>