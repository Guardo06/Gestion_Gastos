</head>
<body>
    <nav style="background: #ffffff; padding: 15px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); text-align: center;">
        <span style="font-weight: bold; color: #1e293b;">👤 Hola, <?= htmlspecialchars($_SESSION['nombre'] ?? 'Usuario') ?></span> | 
        <a href="/gestion_gastos/dashboard.php" style="color: #357abd; font-weight: 500; text-decoration: none; margin: 0 10px;">🏠 Inicio</a> | 
        <a href="/gestion_gastos/ingresos/listar_ingresos.php" style="color: #357abd; font-weight: 500; text-decoration: none; margin: 0 10px;">💰 Ingresos</a> | 
        <a href="/gestion_gastos/gastos/listar_gastos.php" style="color: #357abd; font-weight: 500; text-decoration: none; margin: 0 10px;">📉 Gastos</a> | 
        <a href="/gestion_gastos/auth/logout.php" style="color: #ef4444; font-weight: 500; text-decoration: none; margin: 0 10px;">🚪 Salir</a>
    </nav>