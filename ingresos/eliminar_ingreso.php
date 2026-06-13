<?php

include("../config/conexion.php");

$id = $_GET['id_usuario'];

$sql = "DELETE FROM movimientos
        WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: listar_ingresos.php");