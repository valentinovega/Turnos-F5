<?php
// Carga la cabecera compartida y nombra la acción de alta.
$tituloPagina = 'Crear cancha · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';
?>

<!-- Presenta el formulario para agregar una cancha al complejo. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Canchas</p>
    <h1>Crear cancha</h1>
</section>

<!-- Informa si el controlador rechazó los datos ingresados. -->
<?php if (isset($_GET['resultado']) && $_GET['resultado'] === 'error'): ?>
    <p class="aviso aviso-error">
        No se pudo crear la cancha. Revisá el nombre, el tipo y el estado.
    </p>
<?php endif; ?>

<!-- Envía los datos al controlador de guardado. -->
<form class="formulario" action="guardarCancha.php" method="POST">
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" maxlength="50" required>
    </div>

    <div class="campo">
        <label for="tipo">Tipo de cancha</label>
        <select id="tipo" name="tipo" required>
            <option value="">Seleccioná un tipo</option>
            <option value="Cubierta">Cubierta</option>
            <option value="Al aire libre">Al aire libre</option>
        </select>
    </div>

    <div class="campo">
        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            <option value="Disponible">Disponible</option>
            <option value="Mantenimiento">Mantenimiento</option>
        </select>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Guardar cancha</button>
        <a class="boton boton-secundario" href="indexCanchas.php">Volver</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
