<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Ingreso</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

    <div class="container">
        <h2>Nuevo Ingreso</h2>
        
        <form action="guardar_ingreso.php" method="POST">
            <input type="text" name="descripcion" placeholder="Descripción (Ej. Salario)" required>
            <input type="number" step="0.01" name="monto" placeholder="Monto" required>
            <input type="date" name="fecha" required>

            <button type="submit">Guardar Ingreso</button>
        </form>
        
        <br>
        <a href="../dashboard.php">⬅ Volver al Panel</a>
    </div>

</body>
</html>