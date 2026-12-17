<?php
// Reutiliza la cabecera del panel y prepara los mensajes del CRUD.
$tituloPagina = 'Turnos · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$mensajes = [
    'creado'      => 'El turno se creó correctamente.',
    'actualizado' => 'El turno se actualizó.',
    'eliminado'   => 'El turno se eliminó.',
    'en_uso'      => 'El turno tiene reservas en su historial y se conserva para proteger esos datos.',
    'error'       => 'No se pudo completar la operación del turno.',
];

$resultado = $_GET['resultado'] ?? null;
$esError = $resultado === 'error' || $resultado === 'en_uso';
?>

<!-- Encabezado del listado y acceso al formulario de alta. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Administración</p>
    <h1>Turnos</h1>
    <p>Organizá las fechas y horarios disponibles por cancha.</p>
    <div class="botones">
        <a class="boton" href="crearTurno.php">Crear turno</a>
    </div>
</section>

<!-- Permite encontrar turnos por fecha o cancha. -->
<form class="filtros-turnos" method="GET" action="indexTurnos.php">
    <div class="campo">
        <label for="fecha">Fecha</label>
        <input id="fecha" name="fecha" type="date" value="<?= escapar($fechaFiltro) ?>">
    </div>

    <div class="campo">
        <label for="id_cancha">Cancha</label>
        <select id="id_cancha" name="id_cancha">
            <option value="">Todas las canchas</option>
            <?php foreach ($canchas as $cancha): ?>
                <option
                    value="<?= escapar($cancha->id_cancha) ?>"
                    <?= (int) $idCanchaFiltro === (int) $cancha->id_cancha ? 'selected' : '' ?>
                >
                    <?= escapar($cancha->nombre) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Filtrar</button>
        <a class="boton boton-secundario" href="indexTurnos.php">Limpiar</a>
    </div>
</form>

<!-- Muestra el resultado de la última acción. -->
<?php if ($resultado !== null && isset($mensajes[$resultado])): ?>
    <p class="aviso <?= $esError ? 'aviso-error' : '' ?>">
        <?= escapar($mensajes[$resultado]) ?>
    </p>
<?php endif; ?>

<!-- Lista horarios y la cancha relacionada con cada turno. -->
<div class="tabla-contenedor">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cancha</th>
                <th>Fecha</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($turnos as $turno): ?>
                <?php
                $cancha = $turno->cancha();
                $nombreCancha = $cancha ? $cancha->nombre : 'Cancha eliminada';
                $horaInicio = substr($turno->hora_inicio, 0, 5);
                $horaFin = substr($turno->hora_fin, 0, 5);
                $precioFormateado = '$' . number_format((float) $turno->precio, 0, ',', '.');
                ?>
                <tr class="<?= $turno->pasado ? 'turno-pasado' : 'turno-futuro' ?>">
                    <td><?= escapar($turno->id_turno) ?></td>
                    <td><?= escapar($nombreCancha) ?></td>
                    <td><?= escapar($turno->fecha) ?></td>
                    <td><?= escapar($horaInicio) ?></td>
                    <td><?= escapar($horaFin) ?></td>
                    <td><?= escapar($precioFormateado) ?></td>
                    <td>
                        <div class="acciones">
                            <a
                                class="boton boton-editar"
                                href="editarTurno.php?id=<?= escapar($turno->id_turno) ?>"
                            >
                                Editar
                            </a>
                            <form action="eliminarTurno.php" method="POST"
                                onsubmit="return confirm('¿Eliminar este turno?');"
                            >
                                <input type="hidden" name="id_turno" value="<?= escapar($turno->id_turno) ?>">
                                <button class="boton boton-peligro" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (count($turnos) === 0): ?>
    <p class="vacio">
        <?= $hayFiltros ? 'No hay turnos que coincidan con los filtros.' : 'Todavía no hay turnos cargados.' ?>
    </p>
<?php endif; ?>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
