<?php
session_start();
include("../config/conexion.php");

// Esta parte solo se ejecuta cuando el usuario presiona el botón de "Iniciar Sesión"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capturamos el correo (que viene del input name="usuario") y la contraseña
    $correo = $_POST['usuario']; 
    $clave = $_POST['clave'];

    // Buscamos al usuario en la base de datos por su correo electrónico
    $sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);

        // Verificamos si la contraseña coincide con el hash seguro que guardaste en el registro
        if ($clave == $usuario['password']) {
            
            // Creamos las variables de sesión globales que unificamos para todo el proyecto
            $_SESSION['id_usuario'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];

            // Nos vamos directo al panel de control (salimos de la carpeta auth/)
            header("Location: ../dashboard.php");
            exit();
        } else {
            // Si la clave no coincide, guardamos un mensaje de error
            $error = "Contraseña incorrecta.";
        }
    } else {
        // Si el correo no existe en la base de datos
        $error = "El correo electrónico no está registrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Gestión de Gastos</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

    <div class="container">
        <h2>Control de Gastos</h2>
        <p style="color: #64748b; margin-bottom: 20px;">Ingresa tus credenciales para acceder</p>

        <?php if (isset($error)): ?>
            <p style="color: #ef4444; background-color: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; font-weight: 500;">
                ❌ <?php echo $error; ?>
            </p>
        <?php endif; ?>

        <form action="" method="POST">
            
            <input 
                type="text" 
                name="usuario" 
                placeholder="Correo Electrónico" 
                required>

            <input 
                type="password" 
                name="clave" 
                placeholder="Contraseña" 
                required>

            <button type="submit">Iniciar Sesión</button>
        </form>
        
        <br>
        <p style="font-size: 14px;">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>

</body>
</html>