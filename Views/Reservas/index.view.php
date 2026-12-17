<?php
// Reutiliza la cabecera y prepara los mensajes del módulo de reservas.
$tituloPagina = 'Reservas · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$mensajes = [
    'creado'       => 'La reserva se creó correctamente.',
    'actualizado'  => 'La reserva se actualizó.',
    'eliminado'    => 'La reserva se canceló y quedó en el historial.',
    'correo_error' => 'La reserva se actualizó, pero no se pudo enviar el comprobante por correo.',
    'informe_enviado' => 'El informe mensual fue enviado al correo del administrador.',
    'informe_error' => 'No se pudo generar o enviar el informe mensual.',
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

<!-- Permite solicitar el informe mensual sin crear una vista nueva. -->
<section class="panel-informe">
    <h2>Informe mensual</h2>
    <p>Seleccioná un mes y recibí el informe en tu correo.</p>

    <form action="informeMensual.php" method="POST" class="formulario">
        <input type="hidden" name="token_csrf" value="<?= escapar($tokenCSRF) ?>">

        <?php
        $nombresMeses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre'
        ];
        ?>

        <div class="campo">
            <label for="mes">Mes</label>
            <select id="mes" name="mes" required>
                <?php for ($mes = 1; $mes <= 12; $mes++): ?>
                    <option value="<?= $mes ?>" <?= $mes === (int) date('n') ? 'selected' : '' ?>>
                        <?= escapar($nombresMeses[$mes]) ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="campo">
            <label for="anio">Año</label>
            <input id="anio" name="anio" type="number" value="<?= date('Y') ?>" min="2024" max="<?= date('Y') ?>" required>
        </div>

        <button class="boton" type="submit">Enviar informe por correo</button>
    </form>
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
                    <td>
                        <span class="estado-reserva estado-<?= escapar(strtolower($reserva['estado'])) ?>">
                            <?= escapar($reserva['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="acciones">
                            <a
                                class="boton boton-editar"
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
