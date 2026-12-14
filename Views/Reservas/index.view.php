<?php
// Reutiliza la cabecera y prepara los mensajes del módulo de reservas.
$tituloPagina = 'Reservas · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$mensajes = [
    'creado'       => 'La reserva se creó correctamente.',
    'actualizado'  => 'La reserva se actualizó.',
    'eliminado'    => 'La reserva se canceló y quedó en el historial.',
    'correo_error' => 'La reserva se actualizó, pero no se pudo enviar el comprobante por correo.',
    'error'        => 'No se pudo completar la operación de la reserva.',
];

$resultado = $_GET['resultado'] ?? null;
$error = $resultado === 'error';
?>

<!-- Encabezado del listado y acceso al formulario de reserva. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Administración</p>
    <h1>Reservas</h1>
    <p>Consultá los turnos reservados y su estado.</p>
    <div class="botones">
        <a class="boton" href="crearReserva.php">Crear reserva</a>
    </div>
</section>

<!-- Muestra el resultado de la última acción. -->
<?php if ($resultado !== null && isset($mensajes[$resultado])): ?>
    <p class="aviso <?= $error ? 'aviso-error' : '' ?>">
        <?= escapar($mensajes[$resultado]) ?>
    </p>
<?php endif; ?>

<!-- Lista cada reserva junto con su usuario, turno, cancha y método de pago. -->
<div class="tabla-contenedor">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Cancha y horario</th>
                <th>Método</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservasMostrar as $reserva): ?>
                <tr>
                    <td><?= escapar($reserva['id']) ?></td>
                    <td><?= escapar($reserva['nombreUsuario']) ?></td>
                    <td>
                        <?= escapar($reserva['nombreCancha']) ?>
                        <?php if ($reserva['fecha'] !== ''): ?>
                            <br>
                            <span class="ayuda">
                                <?= escapar($reserva['fecha']) ?> ·
                                <?= escapar($reserva['horaInicio']) ?>–<?= escapar($reserva['horaFin']) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td><?= escapar($reserva['nombreMetodo']) ?></td>
                    <td>$<?= number_format($reserva['precio'], 2, ',', '.') ?></td>
                    <td><?= escapar($reserva['estado']) ?></td>
                    <td>
                        <div class="acciones">
                            <a
                                class="boton boton-secundario"
                                href="editarReserva.php?id=<?= escapar($reserva['id']) ?>"
                            >
                                Editar
                            </a>
                            <?php if ($reserva['puedeCancelar']): ?>
                                <form action="eliminarReserva.php" method="POST"
                                    onsubmit="return confirm('¿Cancelar esta reserva? Se conservará en el historial.');"
                                >
                                    <input type="hidden" name="id_reserva" value="<?= escapar($reserva['id']) ?>">
                                    <button class="boton boton-peligro" type="submit">Cancelar</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($reservasMostrar)): ?>
    <p class="vacio">Todavía no hay reservas registradas.</p>
<?php endif; ?>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
