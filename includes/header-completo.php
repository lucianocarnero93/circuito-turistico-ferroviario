<?php
/**
 * Header COMPLETO - Ruta Rieles & Flores
 * Carga TODOS los archivos CSS de tu estructura
 */

// Constantes básicas si no están definidas
if (!defined('SITE_URL')) {
    define('SITE_URL', 'http://localhost:8000');
}
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Ruta Rieles & Flores');
}

// Variables por defecto
if (!isset($page_title)) {
    $page_title = SITE_NAME;
}
if (!isset($meta_description)) {
    $meta_description = "Circuito turístico en bicicleta por Santa Fe";
}
if (!isset($current_page)) {
    $current_page = 'inicio';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    
    <!-- ============================================= -->
    <!-- CSS BASE (Fundacional) -->
    <!-- ============================================= -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/base/reset.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/base/variables.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/base/tipografia.css">
    
    <!-- ============================================= -->
    <!-- CSS PRINCIPAL -->
    <!-- ============================================= -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/index.css">
    
    <!-- ============================================= -->
    <!-- CSS DE COMPONENTES -->
    <!-- ============================================= -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/componentes/botones.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/componentes/cabecera.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/componentes/pie.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/componentes/tarjetas.css">
    
    <!-- ============================================= -->
    <!-- CSS DE PÁGINAS ESPECÍFICAS -->
    <!-- ============================================= -->
    <?php 
    $pagina_actual = basename($_SERVER['PHP_SELF']);
    ?>
    
    <?php if ($pagina_actual == 'index.php'): ?>
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/paginas/index.css">
    <?php endif; ?>
    
    <?php if ($pagina_actual == 'circuito.php'): ?>
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/paginas/circuito.css">
    <?php endif; ?>
    
    <?php if ($pagina_actual == 'paradas.php'): ?>
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/paginas/paradas.css">
    <?php endif; ?>
    
    <?php if ($pagina_actual == 'reservas.php'): ?>
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/paginas/reservas.css">
    <?php endif; ?>
    
    <?php if ($pagina_actual == 'gastronomia.php'): ?>
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/paginas/gastronomia.css">
    <?php endif; ?>
    
    <?php if ($pagina_actual == 'juegos.php'): ?>
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/paginas/juegos.css">
    <?php endif; ?>
    
    <?php if ($pagina_actual == 'contacto.php'): ?>
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/paginas/contacto.css">
    <?php endif; ?>
    
    <!-- ============================================= -->
    <!-- CSS RESPONSIVE -->
    <!-- ============================================= -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/responsive.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/responsive/movil.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/responsive/tablet.css">
    
    <!-- ============================================= -->
    <!-- CSS DE UTILIDADES -->
    <!-- ============================================= -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/utilidades/animaciones.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/utilidades/ayudas.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/animations.css">
    
    <!-- ============================================= -->
    <!-- FUENTES E ICONOS -->
    <!-- ============================================= -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="<?php echo $current_page; ?>-page">
    <!-- Header Principal -->
    <header class="main-header">
        <div class="header-container">
            <!-- Logo -->
            <div class="logo">
                <a href="<?php echo SITE_URL; ?>/" class="logo-link">
                    <div class="logo-icon">🚴‍♂️</div>
                    <div class="logo-text">
                        <span class="logo-title">Ruta Rieles</span>
                        <span class="logo-subtitle">& Flores</span>
                    </div>
                </a>
            </div>

            <!-- Navegación Principal -->
            <nav class="main-nav">
                <ul class="nav-list">
                    <li class="nav-item <?php echo $current_page == 'inicio' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/" class="nav-link">
                            <i class="fas fa-home"></i>
                            Inicio
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'circuito' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/circuito.php" class="nav-link">
                            <i class="fas fa-route"></i>
                            Circuito
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'paradas' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/paradas.php" class="nav-link">
                            <i class="fas fa-map-marker-alt"></i>
                            Paradas
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'juegos' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/juegos.php" class="nav-link">
                            <i class="fas fa-gamepad"></i>
                            Juegos
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'gastronomia' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/gastronomia.php" class="nav-link">
                            <i class="fas fa-utensils"></i>
                            Gastronomía
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'reservas' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/reservas.php" class="nav-link highlight">
                            <i class="fas fa-calendar-check"></i>
                            Reservar
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="main-content">
