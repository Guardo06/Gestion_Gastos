<?php
session_start();
include("../config/conexion.php");

// Verificamos que los datos realmente vengan por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $descripcion = $_POST['descripcion'];
    $monto = $_POST['monto'];
    $fecha = $_POST['fecha'];
    $categoria = $_POST['categoria']; // Ahora sí llegará el ID desde el select
    
    $usuario = $_SESSION['id_usuario'];

    // Insertamos incluyendo la relación de la categoría y el usuario logueado
    $sql = "INSERT INTO movimientos (descripcion, monto, fecha, tipo, categoria_id, usuario_id)
            VALUES ('$descripcion', '$monto', '$fecha', 'Gasto', '$categoria', '$usuario')";

    if (mysqli_query($conn, $sql)) {
        // Si todo sale bien, volvemos a la lista moderna de gastos
        header("Location: listar_gastos.php");
        exit();
    } else {
        echo "Error crítico al guardar el gasto: " . mysqli_error($conn);
    }
} else {
    // Si intentan entrar al archivo directo sin rellenar el formulario
    header("Location: registrar_gasto.php");
    exit();
}
?>