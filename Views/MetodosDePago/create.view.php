<?php
// Carga la cabecera compartida del panel.
$tituloPagina = 'Agregar método de pago · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';
?>

<!-- Identifica la operación de alta del catálogo. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Métodos de pago</p>
    <h1>Agregar método</h1>
</section>

<?php if (isset($_GET['resultado']) && $_GET['resultado'] === 'error'): ?>
    <p class="aviso aviso-error">
        Ingresá un nombre válido de hasta 255 caracteres.
    </p>
<?php endif; ?>

<!-- Envía el nuevo método al controlador de guardado. -->
<form class="formulario" action="guardarMetodoDePago.php" method="POST">
    <input type="hidden" name="token_csrf" value="<?= escapar($tokenCSRF) ?>">

    <div class="campo">
        <label for="tipo">Nombre del método</label>
        <input id="tipo" name="tipo" type="text" maxlength="255" required>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Guardar método</button>
        <a class="boton boton-secundario" href="indexMetodosDePago.php">Volver</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
