<?php
// Reutiliza la cabecera administrativa y prepara los mensajes del catálogo.
$tituloPagina = 'Métodos de pago · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$mensajes = [
    'creado'      => 'El método de pago se agregó.',
    'actualizado' => 'El método de pago se actualizó.',
    'eliminado'   => 'El método de pago se eliminó.',
    'en_uso'      => 'No se puede eliminar un método usado por reservas.',
    'error'       => 'No se pudo completar la operación.',
];

$resultado = $_GET['resultado'] ?? null;
?>

<!-- Encabezado y acción de alta del catálogo. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Administración</p>
    <h1>Métodos de pago</h1>
    <p>Configurá las opciones que pueden seleccionarse al reservar.</p>
    <div class="botones">
        <a class="boton" href="crearMetodoDePago.php">Agregar método</a>
    </div>
</section>

<!-- Comunica el resultado de la última acción. -->
<?php if ($resultado !== null && isset($mensajes[$resultado])): ?>
    <p class="aviso">
        <?= escapar($mensajes[$resultado]) ?>
    </p>
<?php endif; ?>

<!-- Lista las opciones vigentes del catálogo y sus acciones. -->
<div class="tabla-contenedor">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($metodosDePago as $metodo): ?>
                <tr>
                    <td><?= escapar($metodo->id_metodo_de_pago) ?></td>
                    <td><?= escapar($metodo->tipo) ?></td>
                    <td>
                        <div class="acciones">
                            <a
                                class="boton boton-secundario"
                                href="editarMetodoDePago.php?id=<?= escapar($metodo->id_metodo_de_pago) ?>"
                            >
                                Editar
                            </a>
                            <form action="eliminarMetodoDePago.php" method="POST"
                                onsubmit="return confirm('¿Eliminar este método de pago?');"
                            >
                                <input type="hidden" name="token_csrf" value="<?= escapar($tokenCSRF) ?>">
                                <input type="hidden" name="id_metodo_de_pago" value="<?= escapar($metodo->id_metodo_de_pago) ?>">
                                <button class="boton boton-peligro" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (count($metodosDePago) === 0): ?>
    <p class="vacio">No hay métodos cargados. Agregá al menos uno para habilitar reservas.</p>
<?php endif; ?>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
