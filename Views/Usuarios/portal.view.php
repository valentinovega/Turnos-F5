<?php
// Carga la navegación del cliente para mantener el portal en el mismo estilo.
$tituloPagina = 'Mi cuenta · Tercer Tiempo';
require __DIR__ . '/../Partials/cabeceraUsuario.php';

// Muestra mensajes breves para las acciones realizadas desde el portal.
$mensajes = [
    'reservada' => 'Tu solicitud por $30.000 quedó registrada y el horario está bloqueado hasta que el complejo confirme.',
    'cancelada' => 'La reserva se canceló y quedó guardada en tu historial.',
    'turno_ocupado' => 'Ese turno ya no está disponible. Elegí otro horario.',
    'cancha_no_disponible' => 'La cancha no está habilitada para reservas.',
    'turno_pasado' => 'Ese horario ya comenzó. Elegí otro turno.',
    'sin_metodos' => 'El complejo todavía no configuró métodos de pago. Volvé a intentar más tarde.',
    'correo_error' => 'La reserva se creó, pero no se pudo enviar el comprobante por correo. Revisá la configuración del correo.',
    'error' => 'No se pudo completar la acción. Revisá los datos e intentá nuevamente.'
];
?>
<!-- Presenta el espacio personal y las acciones disponibles al cliente. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Mi cuenta</p>
    <h1>Hola, <?= escapar($usuario->nombre) ?></h1>
    <p>Desde acá podés reservar un turno y revisar el estado de tus reservas.</p>
</section>

<?php
$resultado = $_GET['resultado'] ?? '';
?>

<?php if (isset($mensajes[$resultado])): ?>
    <p class="aviso">
        <?= escapar($mensajes[$resultado]) ?>
    </p>
<?php endif; ?>

<!-- Muestra el calendario diario con siete turnos para cada cancha. -->
<section id="disponibles" class="seccion-portal portal-seccion-reservar" aria-labelledby="titulo-disponibles">
    <div class="encabezado-pagina">
        <h2 id="titulo-disponibles">Turnos disponibles</h2>
        <p>Las tres canchas ofrecen turnos de una hora entre las 16:00 y las 23:00.</p>
    </div>

    <!-- Permite consultar un día futuro sin mostrar fechas anteriores. -->
    <form class="agenda-filtros" action="portalUsuario.php" method="GET">
        <div class="campo">
            <label for="fecha-agenda">Fecha</label>
            <input id="fecha-agenda" type="date" name="fecha" min="<?= escapar($hoy) ?>" value="<?= escapar($fechaSeleccionada) ?>" required>
        </div>
        <button class="boton boton-secundario" type="submit">Ver horarios</button>
    </form>

    <!-- Muestra un aviso si el enlace recibió una fecha pasada o inválida. -->
    <?php if ($fechaInvalida) { 
        ?>  <p class="aviso aviso-error">Elegí una fecha válida desde hoy en adelante.</p>
    <?php } ?>

    <!-- Cada horario libre abre su formulario de confirmación, sin elegir pago en la grilla. -->
    <?php if (count($agenda) > 0) { ?>
        <div class="agenda-canchas">
            <?php foreach ($agenda as $datosCancha) { $cancha = $datosCancha['cancha']; ?>
                <article class="agenda-cancha" aria-labelledby="cancha-<?= escapar($cancha->id_cancha) ?>">
                    <div class="agenda-cancha-titulo"><div>
                        <p class="sobrelinea"><?= escapar($cancha->tipo) ?></p>
                        <h3 id="cancha-<?= escapar($cancha->id_cancha) ?>"><?= escapar($cancha->nombre) ?></h3>
                        <p class="agenda-precio">$30.000 por turno</p>
                    </div>
                    <span class="agenda-fecha"><?= escapar($fechaSeleccionada) ?></span>
        </div>
                    <div class="agenda-slots">
                        <?php foreach ($datosCancha['turnos'] as $franja) {
                            $horaInicio = substr($franja['inicio'], 0, 5);
                            $horaFin = substr($franja['fin'], 0, 5);
                            $horaMostrar = $horaInicio . '–' . $horaFin;
                            $estado = $franja['estado'];
                            $disponible = $estado === 'disponible';
                            $textoEstado = $estado === 'reservado'
                                ? 'Reservado'
                                : ($estado === 'en_curso'
                                    ? 'En curso'
                                    : ($estado === 'pasado'
                                        ? 'Finalizado'
                                        : ($estado === 'cancha_no_disponible' ? 'No disponible' : 'Elegir horario')));
                            if ($disponible) {
                        ?>
                        <form action="../Reservas/confirmarTurno.php" method="GET">
                                <input type="hidden" name="id_cancha" value="<?= escapar($cancha->id_cancha) ?>">
                                <input type="hidden" name="fecha" value="<?= escapar($fechaSeleccionada) ?>">
                                <button class="agenda-slot agenda-slot-disponible" type="submit" name="hora_inicio" value="<?= escapar($horaInicio) ?>" aria-label="Elegir <?= escapar($horaMostrar) ?>">
                                    <span class="agenda-slot-hora"><?= escapar($horaMostrar) ?></span><span class="agenda-slot-estado"><?= escapar($textoEstado) ?></span>
                                </button>
                            </form>
                        <?php } else { ?>
                            <button class="agenda-slot agenda-slot-bloqueado agenda-slot-<?= escapar($estado) ?>" type="button" disabled aria-label="<?= escapar($horaMostrar . ', ' . $textoEstado) ?>">
                                <span class="agenda-slot-hora"><?= escapar($horaMostrar) ?></span><span class="agenda-slot-estado"><?= escapar($textoEstado) ?></span>
                            </button>
                        <?php } } ?>
                    </div>
                </article>
            <?php } ?>
        </div>
    <?php } else { ?><p class="vacio">No hay canchas cargadas para mostrar horarios.</p><?php } ?>
    <p class="ayuda">Cada turno cuesta $30.000. La solicitud queda pendiente hasta que el complejo confirme la reserva.</p>
</section>

<!-- Muestra únicamente las reservas pertenecientes al cliente autenticado. -->
<section id="mis-reservas" class="seccion-portal portal-seccion-reservas" aria-labelledby="titulo-reservas">
    <div class="encabezado-pagina">
        <h2 id="titulo-reservas">Mis reservas</h2>
        <p>Las solicitudes y reservas anteriores se conservan acá.</p>
    </div>
    <?php if (count($misReservas) > 0) { ?>
        <div class="tabla-contenedor"><table>
            <thead>
                <tr>
                    <th>Fecha y horario</th>
                    <th>Cancha</th>
                    <th>Pago</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($misReservas as $reserva): ?>
                    <?php
                    $turno = $reserva->turno();
                    $cancha = $turno ? $turno->cancha() : null;
                    $metodo = $reserva->metodoDePago();
                    $nombreCancha = $cancha ? $cancha->nombre : 'Cancha no disponible';
                    $nombreMetodo = $metodo ? $metodo->tipo : '—';
                    $precio = $turno ? (float) $turno->precio : 0;
                    $puedeCancelar = $reserva->estado !== 'Cancelada';
                    ?>
                    <tr>
                        <td>
                            <?php if ($turno): ?>
                                <?= escapar($turno->fecha) ?><br>
                                <span class="ayuda">
                                    <?= escapar(substr($turno->hora_inicio, 0, 5)) ?>–<?= escapar(substr($turno->hora_fin, 0, 5)) ?>
                                </span>
                            <?php else: ?>
                                Turno no disponible
                            <?php endif; ?>
                        </td>
                        <td><?= escapar($nombreCancha) ?></td>
                        <td><?= escapar($nombreMetodo) ?></td>
                        <td>$<?= number_format($precio, 2, ',', '.') ?></td>
                        <td><?= escapar($reserva->estado) ?></td>
                        <td>
                            <?php if ($puedeCancelar): ?>
                                <form action="../Reservas/cancelarReservaUsuario.php" method="POST"
                                    onsubmit="return confirm('¿Querés cancelar esta reserva?');"
                                >
                                    <input type="hidden" name="token_csrf" value="<?= escapar($tokenCSRF) ?>">
                                    <input type="hidden" name="id_reserva" value="<?= escapar($reserva->id_reserva) ?>">
                                    <button class="boton boton-peligro" type="submit">Cancelar</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php } else { ?><p class="vacio">Todavía no tenés reservas.</p><?php } ?>
</section>
<?php require __DIR__ . '/../Partials/pie.php'; ?>
