<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header("Location: ../auth/login.php");
    exit();
}
include("../config/conexion.php");

// Traemos las categorías de tu base de datos para cargarlas en el menú
$sql_cat = "SELECT * FROM categorias";
$res_cat = mysqli_query($conn, $sql_cat);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Gasto - Control de Gastos</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

    <div class="container">
        <h2>Nuevo Gasto</h2>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">Registra una nueva salida de dinero</p>
        
        <form action="guardar_gasto.php" method="POST">
            
            <label style="display: block; text-align: left; font-weight: 600; color: #475569;">Descripción:</label>
            <input type="text" name="descripcion" placeholder="Ej. Almuerzo, Recarga" required>
            
            <label style="display: block; text-align: left; font-weight: 600; color: #475569;">Monto ($):</label>
            <input type="number" step="0.01" name="monto" placeholder="0.00" required>
            
            <label style="display: block; text-align: left; font-weight: 600; color: #475569;">Fecha:</label>
            <input type="date" name="fecha" required>

            <label style="display: block; text-align: left; font-weight: 600; color: #475569;">Categoría:</label>
            <select name="categoria" required style="width: 100%; padding: 12px 16px; margin: 10px 0 20px 0; border: 1px solid #ccc; border-radius: 8px; font-size: 16px; background-color: #f8fafc;">
                <option value="" disabled selected>Selecciona una categoría</option>
                <?php while($cat = mysqli_fetch_assoc($res_cat)){ ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                <?php } ?>
            </select>

            <button type="submit">Guardar Gasto</button>
        </form>
        
        <br>
        <a href="../dashboard.php">⬅ Volver al Panel</a>
    </div>

</body>
</html>