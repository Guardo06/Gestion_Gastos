<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Control de Gastos</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        /* Estilos específicos para que el menú del Dashboard se vea como un panel de botones limpio */
        .menu-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        .btn-menu {
            display: block;
            background: #ffffff;
            color: #357abd;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
        }
        .btn-menu:hover {
            background: #357abd;
            color: white;
            border-color: #357abd;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(53, 122, 189, 0.2);
            text-decoration: none;
        }
        .btn-logout {
            background: #ef4444 !important;
            color: white !important;
            border-color: #ef4444 !important;
        }
        .btn-logout:hover {
            background: #dc2626 !important;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3) !important;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Panel de Control</h1>
        <p style="color: #64748b; font-size: 16px; margin-bottom: 10px;">
            Bienvenido, <strong><?php echo $_SESSION['nombre']; ?></strong> 👋
        </p>
        
        <hr style="border: 0; height: 1px; background: #e2e8f0; margin: 20px 0;">

        <div class="menu-grid">
            <a href="ingresos/registrar_ingreso.php" class="btn-menu">
                ➕ Registrar Ingreso
            </a>

            <a href="gastos/registrar_gasto.php" class="btn-menu">
                ➖ Registrar Gasto
            </a>

            <a href="gastos/listar_gastos.php" class="btn-menu">
                📊 Ver mis Gastos
            </a>

            <a href="ingresos/listar_ingresos.php" class="btn-menu">
                💰 Ver mis Ingresos
            </a>

            <a href="auth/logout.php" class="btn-menu btn-logout">
                🚪 Cerrar Sesión
            </a>
        </div>
    </div>

</body>
</html>