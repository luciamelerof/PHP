<?php

declare(strict_types=1);

// ===== Constantes compartidas =====
const DIR_DATOS   = __DIR__ . '/datos';
const RUTA_XML    = DIR_DATOS . '/inscripciones.xml';
const DIR_SUBIDAS = __DIR__ . '/subidas';
const CURSOS      = ['php' => 'PHP', 'javascript' => 'JavaScript', 'java' => 'Java'];
const PERMITIDOS  = ['image/png' => 'png', 'application/pdf' => 'pdf'];

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// Carga el XML. Si no existe la carpeta o el fichero, los crea.
function cargarXml(): SimpleXMLElement
{
    if (!is_dir(DIR_DATOS) && !mkdir(DIR_DATOS, 0750, true) && !is_dir(DIR_DATOS)) {
        http_response_code(500);
        exit('No se pudo crear la carpeta de datos');
    }

    if (!file_exists(RUTA_XML)) {
        $vacio = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><inscripciones></inscripciones>');
        $vacio->asXML(RUTA_XML);
    }

    $xml = simplexml_load_file(RUTA_XML);

    if ($xml === false) {
        http_response_code(500);
        exit('No se pudo cargar el XML');
    }

    return $xml;
}

function guardarXml(SimpleXMLElement $xml): bool
{
    return $xml->asXML(RUTA_XML) !== false;
}

// Devuelve el ÍNDICE (0, 1, 2...) de la inscripción con ese id, o null.
// Con el índice puedo leerla ($xml->inscripcion[$i]) y borrarla (unset).
function buscarIndice(SimpleXMLElement $xml, string $id): ?int
{
    $i = 0;
    foreach ($xml->inscripcion as $ins) {
        if ((string) $ins['id'] === $id) {
            return $i;
        }
        $i++;
    }
    return null;
}

// ¿Hay otra inscripción con ese email? ($idExcluido sirve al editar: no me comparo conmigo misma)
function emailRepetido(SimpleXMLElement $xml, string $email, string $idExcluido = ''): bool
{
    foreach ($xml->inscripcion as $ins) {
        if ((string) $ins->email === $email && (string) $ins['id'] !== $idExcluido) {
            return true;
        }
    }
    return false;
}

function siguienteId(SimpleXMLElement $xml): string
{
    $max = 0;
    foreach ($xml->inscripcion as $ins) {
        $num = (int) substr((string) $ins['id'], 1);   // "I007" → 7
        if ($num > $max) {
            $max = $num;
        }
    }
    return 'I' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
}

function idValido(string $id): bool
{
    return preg_match('/^I\d{3}$/', $id) === 1;
}

// Recupera un campo de $_POST ya normalizado
function campoPost(string $clave): string
{
    $valor = $_POST[$clave] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

function validarCampos(string $nombre, string $email, string $edad, string $curso): array
{
    $errores = [];

    if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 60) {
        $errores[] = 'Nombre inválido (2-60 caracteres).';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errores[] = 'Email con formato inválido.';
    }
    if (filter_var($edad, FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 99]]) === false) {
        $errores[] = 'Edad inválida (16-99).';
    }
    if (!array_key_exists($curso, CURSOS)) {
        $errores[] = 'Selecciona un curso válido.';
    }

    return $errores;
}

// Valida $_FILES['documento'].
// Devuelve [errores, extension]. Si no se sube nada y NO es obligatorio → [[], ''].
function validarDocumento(mixed $documento, bool $obligatorio): array
{
    // No ha llegado el campo de archivo
    if ($documento === null) {
        return $obligatorio ? [['Debes adjuntar un archivo.'], ''] : [[], ''];
    }

    if (
        !is_array($documento)
        || !isset($documento['error'], $documento['size'], $documento['tmp_name'])
        || !is_int($documento['error'])
        || !is_int($documento['size'])
        || !is_string($documento['tmp_name'])
    ) {
        return [['No se ha recibido un archivo válido.'], ''];
    }

    if ($documento['error'] === UPLOAD_ERR_NO_FILE) {
        return $obligatorio ? [['Debes adjuntar un archivo.'], ''] : [[], ''];
    }
    if ($documento['error'] !== UPLOAD_ERR_OK) {
        return [['Fallo en la subida.'], ''];
    }
    if ($documento['size'] <= 0 || $documento['size'] > 2 * 1024 * 1024) {
        return [['El archivo debe pesar como máximo 2 MB.'], ''];
    }
    if (!is_uploaded_file($documento['tmp_name'])) {
        return [['El archivo no tiene un origen válido.'], ''];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($documento['tmp_name']);

    if (!isset(PERMITIDOS[$mime])) {
        return [['Solo se admiten archivos PNG o PDF.'], ''];
    }

    return [[], PERMITIDOS[$mime]];
}

// Mueve el archivo a subidas/ con nombre aleatorio. Devuelve el nombre o null si falla.
function moverDocumento(array $documento, string $extension): ?string
{
    if (!is_dir(DIR_SUBIDAS) && !mkdir(DIR_SUBIDAS, 0750, true) && !is_dir(DIR_SUBIDAS)) {
        return null;
    }
    if (!is_writable(DIR_SUBIDAS)) {
        return null;
    }

    $nombreFichero = bin2hex(random_bytes(16)) . '.' . $extension;

    if (!move_uploaded_file($documento['tmp_name'], DIR_SUBIDAS . DIRECTORY_SEPARATOR . $nombreFichero)) {
        return null;
    }

    return $nombreFichero;
}

function borrarDocumento(string $nombreFichero): void
{
    $ruta = DIR_SUBIDAS . DIRECTORY_SEPARATOR . $nombreFichero;

    if ($nombreFichero !== '' && is_file($ruta)) {
        unlink($ruta);
    }
}
