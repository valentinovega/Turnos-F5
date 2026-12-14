<?php
// Carga la cabecera compartida y nombra la acción de edición.
$tituloPagina = 'Editar reserva · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$resultado = $_GET['resultado'] ?? '';

if ($resultado === 'turno_ocupado') {
    $mensajeResultado = 'Ese turno ya no está libre. Elegí otro horario.';
} elseif ($resultado === 'error') {
    $mensajeResultado = 'No se pudieron guardar los cambios. Revisá los datos.';
}

$tieneErrorResultado = $resultado === 'error' || $resultado === 'turno_ocupado';
$sinMetodosPago = empty($metodosDePago);
$precioFormateado = '$' . number_format((float) $precioTurno, 0, ',', '.');
$estadosReserva = ['Pendiente', 'Confirmada', 'Cancelada'];
?>

<!-- Identifica la reserva y permite actualizar su estado o datos asociados. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Reservas</p>
    <h1>Editar reserva</h1>
    <p>ID <?= escapar($reserva->id_reserva) ?></p>
</section>

<!-- Informa si los datos fueron rechazados o el turno ya está ocupado. -->
<?php if ($tieneErrorResultado): ?>
    <p class="aviso aviso-error">
        <?= escapar($mensajeResultado) ?>
    </p>
<?php endif; ?>

<!-- Envía los cambios al controlador de actualización. -->
<form class="formulario" action="actualizarReserva.php" method="POST">
    <!-- Advierte si falta cargar el catálogo que requiere la reserva. -->
    <?php if ($sinMetodosPago): ?>
        <p class="aviso aviso-error">
            No hay métodos de pago cargados en la base. Agregá uno en la tabla metodos_de_pago.
        </p>
    <?php endif; ?>

    <input type="hidden" name="id_reserva" value="<?= escapar($reserva->id_reserva) ?>">

    <div class="campo">
        <label for="id_usuario">Usuario</label>
        <select id="id_usuario" name="id_usuario" required>
            <?php foreach ($usuarios as $usuario): ?>
                <?php $seleccionado = (int) $reserva->id_usuario === (int) $usuario->id_usuario ? 'selected' : ''; ?>
                <option value="<?= escapar($usuario->id_usuario) ?>" <?= $seleccionado ?>>
                    <?= escapar($usuario->nombre) ?> · <?= escapar($usuario->email) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="id_turno">Turno</label>
        <select id="id_turno" name="id_turno" required>
            <?php foreach ($turnos as $turno): ?>
                <?php
                $cancha = $turno->cancha();
                $nombreCancha = $cancha ? $cancha->nombre : 'Cancha';
                $horaInicio = substr($turno->hora_inicio, 0, 5);
                $horaFin = substr($turno->hora_fin, 0, 5);
                $seleccionado = (int) $reserva->id_turno === (int) $turno->id_turno ? 'selected' : '';
                ?>
                <option value="<?= escapar($turno->id_turno) ?>" <?= $seleccionado ?>>
                    <?= escapar($turno->fecha) ?> · <?= escapar($horaInicio) ?>–<?= escapar($horaFin) ?> · <?= escapar($nombreCancha) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="id_metodo_de_pago">Método de pago</label>
        <select id="id_metodo_de_pago" name="id_metodo_de_pago" required>
            <?php foreach ($metodosDePago as $metodo): ?>
                <?php $seleccionado = (int) $reserva->id_metodo_de_pago === (int) $metodo->id_metodo_de_pago ? 'selected' : ''; ?>
                <option value="<?= escapar($metodo->id_metodo_de_pago) ?>" <?= $seleccionado ?>>
                    <?= escapar($metodo->tipo) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="precio">Precio del turno</label>
        <input id="precio" type="text" value="<?= escapar($precioFormateado) ?>" readonly>
        <span class="ayuda">El precio se consulta desde el turno asignado.</span>
    </div>

    <div class="campo">
        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            <?php foreach ($estadosReserva as $estado): ?>
                <?php $seleccionado = $reserva->estado === $estado ? 'selected' : ''; ?>
                <option value="<?= escapar($estado) ?>" <?= $seleccionado ?>>
                    <?= escapar($estado) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Guardar cambios</button>
        <a class="boton boton-secundario" href="indexReservas.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
