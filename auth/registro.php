<?php
include("../config/conexion.php");

if(isset($_POST['registrar'])){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    // Mantienes tu encriptación excelente por defecto
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios(nombre,correo,password)
            VALUES('$nombre','$correo','$password')";

    mysqli_query($conn,$sql);

    header("Location: login.php");
    exit(); // Añadimos buena práctica de corte
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Gestión de Gastos</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

    <div class="container">
        <h2>Crear Cuenta</h2>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">Regístrate para comenzar a organizar tus finanzas</p>

        <form method="POST">

            <input 
                type="text" 
                name="nombre" 
                placeholder="Nombre Completo" 
                required>

            <input 
                type="email" 
                name="correo" 
                placeholder="Correo Electrónico" 
                required>

            <input 
                type="password" 
                name="password" 
                placeholder="Contraseña Segura" 
                required>

            <button type="submit" name="registrar">
                Registrarse
            </button>

        </form>

        <br>
        <p style="font-size: 14px;">¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
    </div>

</body>
</html>