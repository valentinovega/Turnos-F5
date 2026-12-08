<?php
// Carga la cabecera compartida y nombra la acción de alta.
$tituloPagina = 'Crear usuario · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$resultado = $_GET['resultado'] ?? null;
$tieneErrorResultado = $resultado === 'error';
?>

<!-- Presenta el formulario de creación de usuario. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Usuarios</p>
    <h1>Crear usuario</h1>
    <p>Desde este formulario se crean cuentas de cliente. La cuenta administradora se registra previamente en la base de datos.</p>
</section>

<!-- Informa cuando el controlador rechazó datos inválidos o un email duplicado. -->
<?php if ($tieneErrorResultado): ?>
    <p class="aviso aviso-error">
        No se pudo crear el usuario. Revisá los datos, el rol y que el email no esté registrado.
    </p>
<?php endif; ?>

<!-- Envía los datos al controlador que guarda el registro en la base. -->
<form class="formulario" action="guardarUsuario.php" method="POST">
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" maxlength="100" required>
    </div>

    <div class="campo">
        <label for="telefono">Teléfono</label>
        <input id="telefono" name="telefono" type="tel" maxlength="20">
    </div>

    <div class="campo">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="100" required>
    </div>

    <div class="campo">
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" minlength="8" required>
        <span class="ayuda">Se guardará cifrada mediante hash.</span>
    </div>

    <div class="campo">
        <label for="id_rol">Rol</label>
        <select id="id_rol" name="id_rol" required>
            <option value="">Seleccioná un rol</option>
            <?php foreach ($roles as $rol): ?>
                <option value="<?= escapar($rol->id_rol) ?>">
                    <?= escapar($rol->nombre) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Guardar usuario</button>
        <a class="boton boton-secundario" href="indexUsuarios.php">Volver</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
