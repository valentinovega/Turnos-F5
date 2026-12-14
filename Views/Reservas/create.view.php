<?php
// Carga la cabecera compartida y nombra la acción de alta.
$tituloPagina = 'Crear reserva · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$resultado = $_GET['resultado'] ?? '';

if ($resultado === 'turno_ocupado') {
    $mensajeResultado = 'Ese turno acaba de ser reservado. Elegí otro horario.';
} elseif ($resultado === 'error') {
    $mensajeResultado = 'No se pudo crear la reserva. Revisá los datos ingresados.';
}

$tieneErrorResultado = $resultado === 'error' || $resultado === 'turno_ocupado';
$sinMetodosPago = empty($metodosDePago);
$sinTurnos = empty($turnos);
$sinUsuarios = empty($usuarios);
$bloqueaEnvio = $sinTurnos || $sinUsuarios || $sinMetodosPago;
?>

<!-- Presenta el formulario que relaciona usuario, turno y medio de pago. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Reservas</p>
    <h1>Crear reserva</h1>
</section>

<!-- Informa si los datos fueron rechazados o el turno ya dejó de estar libre. -->
<?php if ($tieneErrorResultado): ?>
    <p class="aviso aviso-error">
        <?= escapar($mensajeResultado) ?>
    </p>
<?php endif; ?>

<!-- Envía los datos de la reserva al controlador de guardado. -->
<form class="formulario" action="guardarReserva.php" method="POST">
    <!-- Advierte si falta cargar un catálogo necesario para crear una reserva. -->
    <?php if ($sinMetodosPago): ?>
        <p class="aviso aviso-error">
            No hay métodos de pago cargados en la base. Agregá al menos uno en la tabla metodos_de_pago para habilitar reservas.
        </p>
    <?php endif; ?>

    <div class="campo">
        <label for="id_usuario">Usuario</label>
        <select id="id_usuario" name="id_usuario" required>
            <option value="">Seleccioná un usuario</option>
            <?php foreach ($usuarios as $usuario): ?>
                <option value="<?= escapar($usuario->id_usuario) ?>">
                    <?= escapar($usuario->nombre) ?> · <?= escapar($usuario->email) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="id_turno">Turno disponible</label>
        <select id="id_turno" name="id_turno" required>
            <option value="">Seleccioná un turno</option>
            <?php foreach ($turnos as $turno): ?>
                <?php
                $cancha = $turno->cancha();
                $nombreCancha = $cancha ? $cancha->nombre : 'Cancha';
                $horaInicio = substr($turno->hora_inicio, 0, 5);
                $horaFin = substr($turno->hora_fin, 0, 5);
                ?>
                <option value="<?= escapar($turno->id_turno) ?>">
                    <?= escapar($turno->fecha) ?> · <?= escapar($horaInicio) ?>–<?= escapar($horaFin) ?> · <?= escapar($nombreCancha) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="id_metodo_de_pago">Método de pago</label>
        <select id="id_metodo_de_pago" name="id_metodo_de_pago" required>
            <option value="">Seleccioná un método</option>
            <?php foreach ($metodosDePago as $metodo): ?>
                <option value="<?= escapar($metodo->id_metodo_de_pago) ?>">
                    <?= escapar($metodo->tipo) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Muestra la tarifa informativa; el formulario no la envía porque pertenece al turno. -->
    <div class="campo">
        <label for="precio">Precio del turno</label>
        <input id="precio" type="text" value="$30.000" readonly>
        <span class="ayuda">El importe se consulta desde el turno reservado.</span>
    </div>

    <?php if ($sinTurnos): ?>
        <p class="aviso aviso-error">No hay turnos disponibles. Creá primero un turno libre.</p>
    <?php endif; ?>

    <div class="botones">
        <button class="boton" type="submit" <?= $bloqueaEnvio ? 'disabled' : '' ?>>
            Guardar reserva
        </button>
        <a class="boton boton-secundario" href="indexReservas.php">Volver</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
