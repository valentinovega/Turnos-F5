<?php
// Reutiliza la cabecera del panel y prepara los mensajes del CRUD.
$tituloPagina = 'Canchas · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$mensajes = [
    'creado'      => 'La cancha se creó correctamente.',
    'actualizado' => 'La cancha se actualizó.',
    'eliminado'   => 'La cancha se eliminó.',
    'en_uso'      => 'No se puede eliminar una cancha que tiene turnos asociados.',
    'error'       => 'No se pudo completar la operación de la cancha.',
];

$resultado = $_GET['resultado'] ?? null;
$esError = $resultado === 'error' || $resultado === 'en_uso';
?>

<!-- Encabezado del listado y acceso al formulario de alta. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Administración</p>
    <h1>Canchas</h1>
    <p>Gestioná los espacios cubiertos y al aire libre.</p>
    <div class="botones">
        <a class="boton" href="crearCancha.php">Crear cancha</a>
    </div>
</section>

<!-- Muestra el resultado de la última acción. -->
<?php if ($resultado !== null && isset($mensajes[$resultado])): ?>
    <p class="aviso <?= $esError ? 'aviso-error' : '' ?>">
        <?= escapar($mensajes[$resultado]) ?>
    </p>
<?php endif; ?>

<!-- Lista las canchas y permite editar o quitar las que no tengan turnos. -->
<div class="tabla-contenedor">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($canchas as $cancha): ?>
                <tr>
                    <td><?= escapar($cancha->id_cancha) ?></td>
                    <td><?= escapar($cancha->nombre) ?></td>
                    <td><?= escapar($cancha->tipo) ?></td>
                    <td><?= escapar($cancha->estado) ?></td>
                    <td>
                        <div class="acciones">
                            <a class="boton boton-secundario" href="editarCancha.php?id=<?= escapar($cancha->id_cancha) ?>">
                                Editar
                            </a>
                            <form
                                action="eliminarCancha.php"
                                method="POST"
                                onsubmit="return confirm('¿Eliminar esta cancha? Solo se permite si no tiene turnos.');"
                            >
                                <input type="hidden" name="id_cancha" value="<?= escapar($cancha->id_cancha) ?>">
                                <button class="boton boton-peligro" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (count($canchas) === 0): ?>
    <p class="vacio">Todavía no hay canchas registradas.</p>
<?php endif; ?>

<?php require __DIR__ . '/../Partials/pie.php'; ?>