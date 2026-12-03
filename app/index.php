<?php
require_once 'includes/config.php';
include 'includes/datos.php';
include 'includes/header.php';
?>

<h2>Registro del Guerrero</h2>

<?php if (isset($_GET['error'])): ?>
    <div class="card" style="border-left-color: #ef4444;">
        <strong>Aviso de los Dioses:</strong> <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>

<form action="procesar.php" method="POST">
    <label for="nombre">Nombre del guerrero:</label>
    <input type="text" id="nombre" name="nombre" placeholder="Ej: Kratos" required>

    <label for="dificultad">Dificultad del favor:</label>
    <select id="dificultad" name="dificultad" required>
        <option value="">-- Selecciona dificultad --</option>
        <?php foreach ($dificultades as $d): ?>
            <option value="<?php echo htmlspecialchars($d); ?>"><?php echo htmlspecialchars($d); ?></option>
        <?php endforeach; ?>
    </select>

    <label for="protagonista">Aliado acompañante:</label>
    <select id="protagonista" name="protagonista" required>
        <option value="">-- Selecciona aliado --</option>
        <?php foreach ($personajes as $clave => $nombreCompleto): ?>
            <option value="<?php echo htmlspecialchars($clave); ?>"><?php echo htmlspecialchars($nombreCompleto); ?></option>
        <?php endforeach; ?>
    </select>

    <!-- Mejora 4: Campo comentario -->
    <label for="comentario">Grito de guerra o notas para la misión (opcional):</label>
    <textarea id="comentario" name="comentario" rows="3" placeholder="Ej: ¡Por el Ragnarök!"></textarea>

    <button type="submit">Aceptar Favores</button>
</form>

<?php include 'includes/footer.php'; ?>