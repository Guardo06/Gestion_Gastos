<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validación de seguridad global
if(!isset($_SESSION['id_usuario'])){
    header("Location: /gestion_gastos/auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/gestion_gastos/assets/css/styles.css">
