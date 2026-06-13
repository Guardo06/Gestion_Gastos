<?php

session_start();

if (!isset($_SESSION['id_usuario'])){
    header("Location: ../auth/login.php");
    exit();
}

include("../config/conexion.php");

$descripcion = $_POST['descripcion'];
$monto = $_POST['monto'];
$fecha = $_POST['fecha'];

$usuario = $_SESSION['id_usuario'];

$sql = "INSERT INTO movimientos
(
descripcion,
monto,
fecha,
tipo,
usuario_id
)

VALUES
(
'$descripcion',
'$monto',
'$fecha',
'Ingreso',
'$usuario'
)";

mysqli_query($conn,$sql);

header("Location: listar_ingresos.php");