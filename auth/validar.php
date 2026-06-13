<?php

session_start();

include("../config/conexion.php");

$correo = $_POST['correo'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios
        WHERE correo='$correo'
        AND password='$password'";

$resultado = mysqli_query($conn,$sql);

if(mysqli_num_rows($resultado)>0){

    $fila = mysqli_fetch_assoc($resultado);

    $_SESSION['id_usuario']=$fila['id'];
    $_SESSION['nombre']=$fila['nombre'];

    header("Location: ../dashboard.php");

}else{

    echo "Datos incorrectos";
}

?>