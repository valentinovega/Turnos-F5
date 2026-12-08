<?php
// Carga la cabecera compartida y nombra la acción de edición.
$tituloPagina = 'Editar cancha · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';
?>

<!-- Identifica el registro que se está modificando. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Canchas</p>
    <h1>Editar cancha</h1>
    <p>ID <?= escapar($cancha->id_cancha) ?></p>
</section>

<!-- Informa si el controlador rechazó la modificación. -->
<?php if (isset($_GET['resultado']) && $_GET['resultado'] === 'error'): ?>
    <p class="aviso aviso-error">
        No se pudieron guardar los cambios. Revisá el nombre, el tipo y el estado.
    </p>
<?php endif; ?>

<!-- Envía los datos modificados al controlador correspondiente. -->
<form class="formulario" action="actualizarCancha.php" method="POST">
    <input type="hidden" name="id_cancha" value="<?= escapar($cancha->id_cancha) ?>">

    <div class="campo">
        <label for="nombre">Nombre</label>
        <input
            id="nombre"
            name="nombre"
            type="text"
            maxlength="50"
            value="<?= escapar($cancha->nombre) ?>"
            required
        >
    </div>

    <div class="campo">
        <label for="tipo">Tipo de cancha</label>
        <select id="tipo" name="tipo" required>
            <option value="Cubierta" <?= $cancha->tipo === 'Cubierta' ? 'selected' : '' ?>>
                Cubierta
            </option>
            <option value="Al aire libre" <?= $cancha->tipo === 'Al aire libre' ? 'selected' : '' ?>>
                Al aire libre
            </option>
        </select>
    </div>

    <div class="campo">
        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            <option value="Disponible" <?= $cancha->estado === 'Disponible' ? 'selected' : '' ?>>
                Disponible
            </option>
            <option value="Mantenimiento" <?= $cancha->estado === 'Mantenimiento' ? 'selected' : '' ?>>
                Mantenimiento
            </option>
        </select>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Guardar cambios</button>
        <a class="boton boton-secundario" href="indexCanchas.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
