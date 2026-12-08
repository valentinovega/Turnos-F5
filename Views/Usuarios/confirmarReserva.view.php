<?php
// Carga la navegación del cliente con un enlace para volver al día elegido.
$tituloPagina = 'Confirmar turno · Tercer Tiempo';
require __DIR__ . '/../Partials/cabeceraUsuario.php';

$sinMetodosPago = count($metodosDePago) === 0;
$horaInicioFormateada = substr($horaInicio, 0, 5);
$precioFormateado = '$' . number_format((float) $precio, 0, ',', '.');
$urlVolver = 'portalUsuario.php?fecha=' . urlencode($fechaSeleccionada) . '#disponibles';
?>

<!-- Resume el turno seleccionado antes de aceptar la reserva. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Nueva reserva</p>
    <h1>Confirmá tu turno</h1>
    <p>Revisá el horario y completá tus datos de contacto y pago.</p>
</section>

<!-- Avisa si todavía no hay opciones de pago para completar la solicitud. -->
<?php if ($sinMetodosPago): ?>
    <p class="aviso aviso-error">
        Todavía no hay métodos de pago habilitados. El complejo debe cargar al menos uno antes de aceptar reservas.
    </p>
<?php endif; ?>

<!-- Presenta los datos del horario seleccionado y la tarifa vigente. -->
<section class="reserva-resumen" aria-labelledby="titulo-resumen-reserva">
    <h2 id="titulo-resumen-reserva">Información de la reserva</h2>
    <dl>
        <div>
            <dt>Cancha</dt>
            <dd><?= escapar($cancha->nombre) ?> · <?= escapar($cancha->tipo) ?></dd>
        </div>
        <div>
            <dt>Fecha</dt>
            <dd><?= escapar($fechaSeleccionada) ?></dd>
        </div>
        <div>
            <dt>Horario</dt>
            <dd><?= escapar($horaInicioFormateada) ?>–<?= escapar($horaFin) ?></dd>
        </div>
        <div>
            <dt>Precio por turno</dt>
            <dd><?= escapar($precioFormateado) ?></dd>
        </div>
    </dl>
</section>

<!-- Envía datos de contacto, método de pago y turno a la reserva transaccional. -->
<form class="formulario reserva-confirmar-form" action="guardarReservaUsuario.php" method="POST">
    <input type="hidden" name="token_csrf" value="<?= escapar($tokenCSRF) ?>">
    <input type="hidden" name="id_cancha" value="<?= escapar($cancha->id_cancha) ?>">
    <input type="hidden" name="fecha" value="<?= escapar($fechaSeleccionada) ?>">
    <input type="hidden" name="hora_inicio" value="<?= escapar($horaInicioFormateada) ?>">

    <div class="campo">
        <label for="nombre-cliente">Nombre y apellido</label>
        <input id="nombre-cliente" name="nombre" type="text" autocomplete="name" maxlength="100"
            value="<?= escapar($usuario->nombre) ?>" required>
    </div>

    <div class="campo">
        <label for="telefono-cliente">Teléfono</label>
        <input id="telefono-cliente" name="telefono" type="tel" autocomplete="tel" maxlength="20"
            value="<?= escapar($usuario->telefono) ?>" required>
    </div>

    <div class="campo">
        <label for="metodo-pago">Método de pago</label>
        <select id="metodo-pago" name="id_metodo_de_pago" required
            <?= $sinMetodosPago ? 'disabled' : '' ?>
        >
            <option value="">Seleccioná un método</option>
            <?php foreach ($metodosDePago as $metodo): ?>
                <option value="<?= escapar($metodo->id_metodo_de_pago) ?>">
                    <?= escapar($metodo->tipo) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="botones">
        <button class="boton" type="submit" <?= $sinMetodosPago ? 'disabled' : '' ?>>
            Confirmar reserva
        </button>
        <a class="boton boton-secundario" href="<?= escapar($urlVolver) ?>">
            Cambiar turno
        </a>
    </div>
</form>

<p class="ayuda reserva-ayuda">
    Al confirmar, el horario queda bloqueado para los demás clientes y los datos de contacto se actualizan en tu cuenta.
</p>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
