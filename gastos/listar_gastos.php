<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header("Location: ../auth/login.php");
    exit();
}
include("../config/conexion.php");

$id = $_SESSION['id_usuario'];
// Traemos solo los movimientos que sean del tipo 'Gasto' para este usuario
$sql = "SELECT * FROM movimientos WHERE usuario_id='$id' AND tipo='Gasto'";
$resultado = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Gastos - Control de Gastos</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

    <div class="container container-wide">
        <h2>Lista de Gastos</h2>
        
        <div style="text-align: left; margin-bottom: 15px;">
            <a href="registrar_gasto.php" style="background: #357abd; color: white; padding: 10px 15px; border-radius: 8px; font-weight: bold;">
                ➕ Nuevo Gasto
            </a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Monto</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
            <?php while($fila = mysqli_fetch_assoc($resultado)){ ?>
            <tr>
                <td><?= $fila['id'] ?></td>
                <td><?= $fila['descripcion'] ?></td>
                <td style="color: #ef4444; font-weight: 500;">$<?= number_format($fila['monto'], 2) ?></td>
                <td><?= date('d/m/Y', strtotime($fila['fecha'])) ?></td>
                <td>
                    <a href="editar.php?id=<?= $fila['id'] ?>" style="color: #357abd;">✏️ Editar</a> | 
                    <a href="eliminar_gasto.php?id=<?= $fila['id'] ?>" style="color: #ef4444;" onclick="return confirm('¿Seguro que deseas eliminar este gasto?')">🗑️ Borrar</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <br><br>
        <a href="../dashboard.php">⬅ Volver al Panel</a>
    </div>

</body>
</html>