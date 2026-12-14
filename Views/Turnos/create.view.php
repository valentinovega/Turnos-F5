<?php

// Define el título y carga la cabecera.
$tituloPagina = 'Crear turno · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$resultado = $_GET['resultado'] ?? '';

if ($resultado === 'superpuesto') {
    $mensajeResultado = 'Ese horario se superpone con otro turno de la misma cancha.';
} elseif ($resultado === 'error') {
    $mensajeResultado = 'No se pudo crear el turno. Revisá la fecha y el rango horario.';
}

$tieneErrorResultado = $resultado === 'error' || $resultado === 'superpuesto';

$sinCanchas = empty($canchas);
$fechaMinima = date('Y-m-d');
?>

<!-- Presenta el formulario para asignar una fecha y franja horaria a una cancha. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Turnos</p>
    <h1>Crear turno</h1>
</section>

<!-- Informa si faltan datos o si el horario se superpone con otro turno. -->
<?php if ($tieneErrorResultado): ?>
    <p class="aviso aviso-error">
        <?= escapar($mensajeResultado) ?>
    </p>
<?php endif; ?>

<!-- Envía el turno nuevo al controlador de guardado. -->
<form class="formulario" action="guardarTurno.php" method="POST">
    <!-- Informa si todavía no hay canchas para programar turnos. -->
    <?php if ($sinCanchas): ?>
        <p class="aviso aviso-error">
            Primero creá una cancha disponible para poder programar turnos.
        </p>
    <?php endif; ?>

    <div class="campo">
        <label for="id_cancha">Cancha</label>
        <select id="id_cancha" name="id_cancha" required>
            <option value="">Seleccioná una cancha</option>
            <?php foreach ($canchas as $cancha): ?>
                <option value="<?= escapar($cancha->id_cancha) ?>">
                    <?= escapar($cancha->nombre) ?> · <?= escapar($cancha->tipo) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="fecha">Fecha</label>
        <input id="fecha" name="fecha" type="date" min="<?= escapar($fechaMinima) ?>" required>
    </div>

    <div class="campo">
        <label for="hora_inicio">Hora de inicio</label>
        <input id="hora_inicio" name="hora_inicio" type="time" required>
    </div>

    <div class="campo">
        <label for="hora_fin">Hora de fin</label>
        <input id="hora_fin" name="hora_fin" type="time" required>
    </div>

    <div class="campo">
        <label for="precio">Precio por turno</label>
        <input id="precio" value="30.000" type="text" readonly>
        <span class="ayuda">La tarifa del turno es $30.000.</span>
    </div>

    <div class="botones">
        <button class="boton" type="submit" <?= $sinCanchas ? 'disabled' : '' ?>>
            Guardar turno
        </button>
        <a class="boton boton-secundario" href="indexTurnos.php">Volver</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
