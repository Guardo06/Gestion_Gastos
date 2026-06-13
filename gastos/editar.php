<?php
session_start();

// 1. Validar que el usuario tenga la sesión activa
if(!isset($_SESSION['id_usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

include("../config/conexion.php");

// 2. Capturar el ID del gasto que viene por la URL (?id=...)
if(!isset($_GET['id'])){
    header("Location: listar_gastos.php");
    exit();
}

$id_movimiento = $_GET['id'];
$id_usuario = $_SESSION['id_usuario'];

// 3. Traer los datos del gasto asegurando que pertenezca al usuario activo
$sql = "SELECT * FROM movimientos WHERE id = '$id_movimiento' AND usuario_id = '$id_usuario' AND tipo = 'Gasto'";
$resultado = mysqli_query($conn, $sql);
$fila = mysqli_fetch_assoc($resultado);

// Si no existe el registro, lo sacamos por seguridad
if(!$fila){
    header("Location: listar_gastos.php");
    exit();
}

// 4. Traer todas las categorías disponibles para el menú desplegable
$sql_cat = "SELECT * FROM categorias";
$res_cat = mysqli_query($conn, $sql_cat);

// 5. Procesar la actualización cuando se presione el botón
if(isset($_POST['actualizar_gasto'])){
    $descripcion = $_POST['descripcion'];
    $monto = $_POST['monto'];
    $fecha = $_POST['fecha'];
    $categoria = $_POST['categoria'];

    $sql_update = "UPDATE movimientos SET 
                   descripcion='$descripcion', 
                   monto='$monto', 
                   fecha='$fecha',
                   categoria_id='$categoria'
                   WHERE id='$id_movimiento' AND usuario_id='$id_usuario'";

    if(mysqli_query($conn, $sql_update)){
        header("Location: listar_gastos.php");
        exit();
    } else {
        $error = "Error al actualizar el gasto: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Gasto - Control de Gastos</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

    <div class="container">
        <h2>Editar Gasto</h2>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">Modifica los datos del gasto seleccionado</p>

        <?php if(isset($error)): ?>
            <p style="color: #ef4444; background-color: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;">
                ❌ <?php echo $error; ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label style="display: block; text-align: left; font-weight: 600; color: #475569;">Descripción:</label>
            <input 
                type="text" 
                name="descripcion" 
                value="<?= htmlspecialchars($fila['descripcion']) ?>" 
                required>

            <label style="display: block; text-align: left; font-weight: 600; color: #475569;">Monto ($):</label>
            <input 
                type="number" 
                step="0.01" 
                name="monto" 
                value="<?= $fila['monto'] ?>" 
                required>

            <label style="display: block; text-align: left; font-weight: 600; color: #475569;">Fecha:</label>
            <input 
                type="date" 
                name="fecha" 
                value="<?= $fila['fecha'] ?>" 
                required>

            <label style="display: block; text-align: left; font-weight: 600; color: #475569;">Categoría:</label>
            <select name="categoria" required style="width: 100%; padding: 12px 16px; margin: 10px 0 20px 0; border: 1px solid #ccc; border-radius: 8px; font-size: 16px; background-color: #f8fafc;">
                <?php while($cat = mysqli_fetch_assoc($res_cat)){ ?>
                    <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $fila['categoria_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </option>
                <?php } ?>
            </select>

            <button type="submit" name="actualizar_gasto">
                Actualizar Gasto
            </button>

        </form>

        <br>
        <a href="listar_gastos.php">Cancelar y Volver</a>
    </div>

</body>
</html>