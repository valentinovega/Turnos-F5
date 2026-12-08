<?php
// Carga la cabecera compartida y nombra la acción de edición.
$tituloPagina = 'Editar usuario · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

$resultado = $_GET['resultado'] ?? null;
$tieneErrorResultado = $resultado === 'error';
?>

<!-- Presenta los datos actuales y permite cambiarlos. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Usuarios</p>
    <h1>Editar usuario</h1>
    <p>ID <?= escapar($usuario->id_usuario) ?></p>
</section>

<!-- Informa cuando el controlador rechazó los cambios enviados. -->
<?php if ($tieneErrorResultado): ?>
    <p class="aviso aviso-error">
        No se pudieron guardar los cambios. Revisá los datos y el email.
    </p>
<?php endif; ?>

<!-- Envía los cambios al controlador de actualización. -->
<form class="formulario" action="actualizarUsuario.php" method="POST">
    <input type="hidden" name="id_usuario" value="<?= escapar($usuario->id_usuario) ?>">

    <div class="campo">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" maxlength="100" value="<?= escapar($usuario->nombre) ?>" required>
    </div>

    <div class="campo">
        <label for="telefono">Teléfono</label>
        <input id="telefono" name="telefono" type="tel" maxlength="20" value="<?= escapar($usuario->telefono) ?>">
    </div>

    <div class="campo">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="100" value="<?= escapar($usuario->email) ?>" required>
    </div>

    <div class="campo">
        <label for="password">Nueva contraseña</label>
        <input id="password" name="password" type="password" minlength="8">
        <span class="ayuda">Dejala vacía para conservar la contraseña actual.</span>
    </div>

    <div class="campo">
        <label for="id_rol">Rol</label>
        <select id="id_rol" name="id_rol" required>
            <?php foreach ($roles as $rol): ?>
                <?php $seleccionado = (int) $usuario->id_rol === (int) $rol->id_rol ? 'selected' : ''; ?>
                <option value="<?= escapar($rol->id_rol) ?>" <?= $seleccionado ?>>
                    <?= escapar($rol->nombre) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="botones">
        <button class="boton" type="submit">Guardar cambios</button>
        <a class="boton boton-secundario" href="indexUsuarios.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
