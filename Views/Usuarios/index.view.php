<?php
// Reutiliza la cabecera del panel para mantener navegación y estilos comunes.
$tituloPagina = 'Usuarios · Tercer Tiempo';
require __DIR__ . '/../Partials/cabecera.php';

// Traduce los estados de operación recibidos por la URL a mensajes visibles.
$mensajes = [
    'creado' => 'El usuario se creó correctamente.',
    'actualizado' => 'Los datos del usuario se actualizaron.',
    'eliminado' => 'El usuario se eliminó correctamente.',
    'error' => 'No se pudo completar la operación del usuario.'
];
?>
<!-- Encabezado del listado y acceso al formulario de alta. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Administración</p>
    <h1>Usuarios</h1>
    <p>Consultá las cuentas registradas y el rol asignado a cada una.</p>
    <div class="botones"><a class="boton" href="crearUsuario.php">Crear usuario</a></div>
</section>

<!-- Muestra el resultado de la última acción, si existe. -->
<?php if (isset($_GET['resultado'], $mensajes[$_GET['resultado']])) { ?>
    <p class="aviso"><?= escapar($mensajes[$_GET['resultado']]) ?></p>
<?php } ?>

<!-- Tabla de usuarios con acciones de edición y eliminación. -->
<div class="tabla-contenedor">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($usuarios as $usuario) { $rol = $usuario->rol(); ?>
            <tr>
                <td><?= escapar($usuario->id_usuario) ?></td>
                <td><?= escapar($usuario->nombre) ?></td>
                <td><?= escapar($usuario->telefono ?: '—') ?></td>
                <td><?= escapar($usuario->email) ?></td>
                <td><?= escapar($rol ? $rol->nombre : 'Sin rol') ?></td>
                <td>
                    <div class="acciones">
                        <a class="boton boton-secundario" href="editarUsuario.php?id=<?= escapar($usuario->id_usuario) ?>">Editar</a>
                        <form action="eliminarUsuario.php" method="POST" onsubmit="return confirm('¿Querés eliminar esta cuenta? Sus reservas asociadas también se eliminarán.');">
                            <input type="hidden" name="id_usuario" value="<?= escapar($usuario->id_usuario) ?>">
                            <button class="boton boton-peligro" type="submit">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- Informa si todavía no hay cuentas cargadas. -->
<?php if (empty($usuarios)): ?>
    <p class="vacio">Todavía no hay usuarios registrados.</p>
<?php endif; ?>

<?php require __DIR__ . '/../Partials/pie.php'; ?>
