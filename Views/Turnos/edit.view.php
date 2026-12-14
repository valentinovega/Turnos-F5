<?php

// Define el título y carga la cabecera.
$tituloPagina = 'Editar turno · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$resultado = $_GET['resultado'] ?? '';

if ($resultado === 'superpuesto') {
    $mensajeResultado = 'Ese horario se superpone con otro turno de la misma cancha.';
} elseif ($resultado === 'error') {
    $mensajeResultado = 'No se pudieron guardar los cambios. Revisá la fecha y el horario.';
}

$tieneErrorResultado = $resultado === 'error' || $resultado === 'superpuesto';

$horaInicio = substr($turno->hora_inicio, 0, 5);
$horaFin = substr($turno->hora_fin, 0, 5);
$precioFormateado = '$' . number_format((float) $turno->precio, 0, ',', '.');
?>

<!-- Identifica el turno que se está modificando. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Turnos</p>
    <h1>Editar turno</h1>
    <p>ID <?= escapar($turno->id_turno) ?></p>
</section>

<!-- Informa si faltan datos o si el horario se cruza con otro turno. -->
<?php if ($tieneErrorResultado): ?>
    <p class="aviso aviso-error">
        <?= escapar($mensajeResultado) ?>
    </p>
<?php endif; ?>

<!-- Envía la actualización al controlador correspondiente. -->
<form class="formulario" action="actualizarTurno.php" method="POST">
    <input type="hidden" name="id_turno" value="<?= escapar($turno->id_turno) ?>">

    <div class="campo">
        <label for="id_cancha">Cancha</label>
        <select id="id_cancha" name="id_cancha" required>
            <?php foreach ($canchas as $cancha): ?>
                <?php $seleccionada = (int) $turno->id_cancha === (int) $cancha->id_cancha ? 'selected' : ''; ?>
                <option value="<?= escapar($cancha->id_cancha) ?>" <?= $seleccionada ?>>
                    <?= escapar($cancha->nombre) ?> · <?= escapar($cancha->tipo) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="fecha">Fecha</label>
        <input id="fecha" name="fecha" type="date" value="<?= escapar($turno->fecha) ?>" required>
    </div>

    <div class="campo">
        <label for="hora_inicio">Hora de inicio</label>
        <input id="hora_inicio" name="hora_inicio" type="time" value="<?= escapar($horaInicio) ?>" required>
    </div>

    <div class="campo">
        <label for="hora_fin">Hora de fin</label>
        <input id="hora_fin" name="hora_fin" type="time" value="<?= escapar($horaFin) ?>" required>
    </div>

    <div class="campo">
        <label for="precio">Precio por turno</label>
        <input id="precio" value="<?= escapar($precioFormateado) ?>" type="text" readonly>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Guardar cambios</button>
        <a class="boton boton-secundario" href="indexTurnos.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
