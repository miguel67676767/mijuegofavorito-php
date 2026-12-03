<?php
require_once 'includes/config.php';
include 'includes/datos.php';
include 'includes/funciones.php';
include 'includes/header.php';

$nombre       = $_GET['nombre'] ?? 'Guerrero anónimo';
$dificultad   = $_GET['dificultad'] ?? 'Fácil';
$protagonista = $_GET['protagonista'] ?? '';
$comentario   = $_GET['comentario'] ?? '';

$misionesFiltradas = filtrarPorDificultad($misiones, $dificultad);
ordenarPorRecompensa($misionesFiltradas); // Mejora 5
$totalRecompensa   = calcularRecompensaTotal($misionesFiltradas);
$misionTop         = obtenerMisionMasCara($misionesFiltradas); // Mejora 3
?>

<h2>📜 Registro de la Expedición</h2>
<p><?php echo saludarGuerrero($nombre); ?></p>
<p><strong>Dificultad elegida:</strong> <?php echo htmlspecialchars($dificultad); ?></p>
<p><strong>Aliado asignado:</strong> <?php echo htmlspecialchars($personajes[$protagonista] ?? $protagonista); ?></p>

<?php if (!empty($comentario)): ?>
    <div class="card" style="border-left-color: #d4af37;">
        <strong>Notas del guerrero:</strong> "<?php echo htmlspecialchars($comentario); ?>"
    </div>
<?php endif; ?>

<hr style="border-color: #2c3e50;">
<h3>⚔️ Favores asignados (<?php echo count($misionesFiltradas); ?>)</h3>

<?php if (count($misionesFiltradas) > 0): ?>
    <?php foreach ($misionesFiltradas as $mision): ?>
        <div class="card">
            <h4><?php echo htmlspecialchars($mision['nombre']); ?></h4>
            <p><?php echo htmlspecialchars($mision['descripcion']); ?></p>
            <p><strong>Nivel de amenaza:</strong> <?php echo generarEstrellas($mision['dificultad']); ?></p>
            <p>
                <span class="badge"><?php echo htmlspecialchars($mision['dificultad']); ?></span>
                <strong>Recompensa:</strong> <?php echo MONEDA . number_format($mision['recompensa'], 0, ',', '.'); ?>
            </p>
            <p><strong>Héroe principal del favor:</strong> <?php echo htmlspecialchars($mision['protagonista']); ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">
        <p>No hay favores disponibles con esa dificultad.</p>
    </div>
<?php endif; ?>

<hr style="border-color: #2c3e50;">
<h3>💰 Botín de Guerra</h3>
<div class="card">
    <p><strong>Plata total estimada:</strong> <?php echo MONEDA . number_format($totalRecompensa, 0, ',', '.'); ?></p>
    <p><strong>Número de favores:</strong> <?php echo count($misionesFiltradas); ?></p>
    <?php if ($misionTop !== null): ?>
        <p><strong>Favor más lucrativo:</strong> <?php echo htmlspecialchars($misionTop['nombre']); ?> (<?php echo MONEDA . number_format($misionTop['recompensa'], 0, ',', '.'); ?>)</p>
    <?php endif; ?>
</div>

<p><a href="index.php">← Volver a seleccionar otro favor</a></p>

<?php include 'includes/footer.php'; ?>