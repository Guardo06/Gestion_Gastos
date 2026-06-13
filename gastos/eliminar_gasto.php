<?php
session_start();

// 1. Validar seguridad: que el usuario de verdad esté logueado
if(!isset($_SESSION['id_usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

include("../config/conexion.php");

// 2. Capturar el "id" correcto que viene desde listar_gastos.php
if(isset($_GET['id'])){
    $id_movimiento = $_GET['id'];
    $id_usuario = $_SESSION['id_usuario'];

    // 3. Borrar el gasto asegurando que pertenezca al usuario que tiene la sesión abierta
    $sql = "DELETE FROM movimientos WHERE id='$id_movimiento' AND usuario_id='$id_usuario' AND tipo='Gasto'";
    
    mysqli_query($conn, $sql);
}

// 4. Redirigir de vuelta a la lista actualizada
header("Location: listar_gastos.php");
exit();
?>