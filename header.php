<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raing</title>
    
    <!-- Bootstrap CSS -->
    
    <!-- CSS personalizados (rutas absolutas desde la raíz) -->
    <link rel="stylesheet" href="/Raing/assets/css/estilos.css">
    <link rel="stylesheet" href="/Raing/assets/css/header.css">     
    <link rel="stylesheet" href="/Raing/assets/css/footer.css">



    <script rel="stylesheet" href="/Raing/assets/js/menu.js"></script>
</head>
<body>
    <!-- Header con menú -->
   <header class="header">
    <div class="header-container">
        <a href="/" class="header-logo">Raing</a>
        <button class="menu-toggle" aria-label="Menú" aria-expanded="false" aria-controls="main-nav">
            <span class="menu-icon">☰</span>
            <span class="sr-only">Menú</span>
        </button>
        <nav class="nav" id="main-nav">
            <ul class="nav-list">
                <li class="nav-item"><a href="/Raing/index.php" class="nav-link">Inicio</a></li>
                <li class="nav-item"><a href="/Raing/paginas/productos.php" class="nav-link">Productos</a></li>
                <li class="nav-item"><a href="/Raing/paginas/contacto.php" class="nav-link">Contacto</a></li>
                <li class="nav-item"><a href="/Raing/admin.php" class="nav-link">Cuentas</a></li>

                
            </ul>
        </nav>
    </div>
</header>

