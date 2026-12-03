<?php
require_once 'includes/config.php';
include 'includes/datos.php';

$nombre       = trim($_POST['nombre'] ?? '');
$dificultad   = trim($_POST['dificultad'] ?? '');
$protagonista = trim($_POST['protagonista'] ?? '');
$comentario   = trim($_POST['comentario'] ?? '');

if (empty($nombre) || empty($dificultad) || empty($protagonista)) {
    header('Location: index.php?error=Todos los campos obligatorios deben completarse');
    exit;
}

$parametros = http_build_query([
    'nombre'       => $nombre,
    'dificultad'   => $dificultad,
    'protagonista' => $protagonista,
    'comentario'   => $comentario
]);

header('Location: resultados.php?' . $parametros);
exit;
?>