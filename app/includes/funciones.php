<?php
function calcularRecompensaTotal(array $listaMisiones): int {
    $total = 0;
    foreach ($listaMisiones as $mision) {
        $total += $mision['recompensa'];
    }
    return $total;
}

function filtrarPorDificultad(array $listaMisiones, string $dificultad): array {
    $resultado = [];
    foreach ($listaMisiones as $mision) {
        if ($mision['dificultad'] === $dificultad) {
            $resultado[] = $mision;
        }
    }
    return $resultado;
}

function saludarGuerrero(string $nombre): string {
    return "Guerrero <strong>" . htmlspecialchars($nombre) . "</strong>, bienvenido a " . REINO . ".";
}

// Mejora 1: Función con bucle for para generar runas/estrellas de dificultad
function generarEstrellas(string $dificultad): string {
    $cantidad = 1;
    if ($dificultad === 'Media') $cantidad = 2;
    if ($dificultad === 'Difícil') $cantidad = 3;

    $salida = "";
    for ($i = 0; $i < $cantidad; $i++) {
        $salida .= "⚔️";
    }
    return $salida;
}

// Mejora 3: Obtener la misión con mayor recompensa
function obtenerMisionMasCara(array $listaMisiones): ?array {
    if (empty($listaMisiones)) return null;
    $masCara = $listaMisiones[0];
    foreach ($listaMisiones as $mision) {
        if ($mision['recompensa'] > $masCara['recompensa']) {
            $masCara = $mision;
        }
    }
    return $masCara;
}

// Mejora 5: Ordenar misiones de mayor a menor recompensa usando usort()
function ordenarPorRecompensa(array &$listaMisiones): void {
    usort($listaMisiones, function ($a, $b) {
        return $b['recompensa'] <=> $a['recompensa'];
    });
}
?>