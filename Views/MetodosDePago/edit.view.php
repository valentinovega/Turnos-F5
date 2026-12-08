<?php
// Carga la cabecera compartida del panel.
$tituloPagina = 'Editar método de pago · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';
?>

<!-- Identifica el método que se está editando. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Métodos de pago</p>
    <h1>Editar método</h1>
    <p>ID <?= escapar($metodoDePago->id_metodo_de_pago) ?></p>
</section>

<?php if (isset($_GET['resultado']) && $_GET['resultado'] === 'error'): ?>
    <p class="aviso aviso-error">
        No se pudo guardar el cambio. Revisá el nombre del método.
    </p>
<?php endif; ?>

<!-- Envía el nombre actualizado al controlador correspondiente. -->
<form class="formulario" action="actualizarMetodoDePago.php" method="POST">
    <input type="hidden" name="token_csrf" value="<?= escapar($tokenCSRF) ?>">
    <input type="hidden" name="id_metodo_de_pago" value="<?= escapar($metodoDePago->id_metodo_de_pago) ?>">

    <div class="campo">
        <label for="tipo">Nombre del método</label>
        <input id="tipo" name="tipo" type="text" maxlength="255" value="<?= escapar($metodoDePago->tipo) ?>" required>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Guardar cambios</button>
        <a class="boton boton-secundario" href="indexMetodosDePago.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
