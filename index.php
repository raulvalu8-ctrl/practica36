<?php
// Configuración de acceso al servidor local de WAMP
$servidor = "localhost";
$usuario_db = "root";
$clave_db = "";
$nombre_base_datos = "sistema_escolar_p36";

// Establecer conexión inicial
$conexion = new mysqli($servidor, $usuario_db, $clave_db);

if ($conexion->connect_error) {
    die("Fallo en la conexión: " . $conexion->connect_error);
}

// Inicialización automática de la estructura de datos
$conexion->query("CREATE DATABASE IF NOT EXISTS $nombre_base_datos");
$conexion->select_db($nombre_base_datos);

$query_tabla = "CREATE TABLE IF NOT EXISTS alumnos (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(120),
    apellidos_paternos VARCHAR(120),
    mail_contacto VARCHAR(120),
    clave_acceso VARCHAR(120)
)";
$conexion->query($query_tabla);

// LÓGICA DE OPERACIONES (CRUD)
$registro_a_editar = null;

// Acción: Borrar registro
if (isset($_GET['delete'])) {
    $id_del = $_GET['delete'];
    $conexion->query("DELETE FROM alumnos WHERE id_usuario = $id_del");
    header("Location: index.php"); // Limpiar URL
}

// Acción: Preparar edición
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $res = $conexion->query("SELECT * FROM alumnos WHERE id_usuario = $id_edit");
    $registro_a_editar = $res->fetch_assoc();
}

// Acción: Guardar nuevo o Actualizar existente
if (isset($_POST['procesar_formulario'])) {
    $id = $_POST['id_ref'];
    $nom = $_POST['f_nombre'];
    $ape = $_POST['f_apellido'];
    $cor = $_POST['f_correo'];
    $pass = $_POST['f_pass'];

    if (!empty($id)) {
        // Modo Actualizar
        $conexion->query("UPDATE alumnos SET nombre_completo='$nom', apellidos_paternos='$ape', mail_contacto='$cor', clave_acceso='$pass' WHERE id_usuario=$id");
    } else {
        // Modo Registrar
        $conexion->query("INSERT INTO alumnos (nombre_completo, apellidos_paternos, mail_contacto, clave_acceso) VALUES ('$nom', '$ape', '$cor', '$pass')");
    }
    header("Location: index.php");
}

$lista_usuarios = $conexion->query("SELECT * FROM alumnos ORDER BY id_usuario DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Gestión - Ejercicio 36</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #e9ecef; color: #333; }
        .main-wrapper { max-width: 850px; margin: 40px auto; background: #fff; padding: 30px; border-top: 5px solid #28a745; border-radius: 4px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #28a745; text-transform: uppercase; letter-spacing: 1px; }
        .form-group { margin-bottom: 15px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-action { width: 100%; background: #28a745; color: white; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .btn-action:hover { background: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 14px; }
        th { background: #343a40; color: white; padding: 12px; }
        td { padding: 10px; border-bottom: 1px solid #dee2e6; text-align: center; }
        .opt-btn { padding: 6px 12px; text-decoration: none; border-radius: 3px; font-size: 12px; color: white; }
        .edit-color { background: #17a2b8; }
        .del-color { background: #dc3545; }
    </style>
</head>
<body>

<div class="main-wrapper">
    <h2>Administración de Usuarios</h2>

    <form method="POST">
        <input type="hidden" name="id_ref" value="<?= $registro_a_editar['id_usuario'] ?? '' ?>">
        
        <div class="form-group">
            <input type="text" name="f_nombre" placeholder="Nombre(s)" required value="<?= $registro_a_editar['nombre_completo'] ?? '' ?>">
        </div>
        <div class="form-group">
            <input type="text" name="f_apellido" placeholder="Apellidos" required value="<?= $registro_a_editar['apellidos_paternos'] ?? '' ?>">
        </div>
        <div class="form-group">
            <input type="email" name="f_correo" placeholder="Correo Electrónico" required value="<?= $registro_a_editar['mail_contacto'] ?? '' ?>">
        </div>
        <div class="form-group">
            <input type="password" name="f_pass" placeholder="Contraseña" required value="<?= $registro_a_editar['clave_acceso'] ?? '' ?>">
        </div>

        <button type="submit" name="procesar_formulario" class="btn-action">
            <?= $registro_a_editar ? 'GUARDAR CAMBIOS' : 'CREAR NUEVO REGISTRO' ?>
        </button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>E-mail</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $lista_usuarios->fetch_assoc()): ?>
            <tr>
                <td>#<?= $row['id_usuario'] ?></td>
                <td><?= $row['nombre_completo'] ?></td>
                <td><?= $row['apellidos_paternos'] ?></td>
                <td><?= $row['mail_contacto'] ?></td>
                <td>
                    <a href="?edit=<?= $row['id_usuario'] ?>" class="opt-btn edit-color">Modificar</a>
                    <a href="?delete=<?= $row['id_usuario'] ?>" class="opt-btn del-color" onclick="return confirm('¿Eliminar registro?')">Borrar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>