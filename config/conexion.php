<?php

$servidor="localhost";
$usuario="root";
$password="";
$bd="gestion_gastos";

$conn = mysqli_connect(
    $servidor,
    $usuario,
    $password,
    $bd
);

if(!$conn){
    die("Error de conexión");
}

?>