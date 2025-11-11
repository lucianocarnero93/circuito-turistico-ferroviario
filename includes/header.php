<?php
/**
 * Header de la aplicación Ruta Rieles & Flores
 */

// Verificar si las variables necesarias están definidas
if (!isset($page_title)) {
    $page_title = SITE_NAME;
}

if (!isset($meta_description)) {
    $meta_description = "Circuito turístico en bicicleta por Santa Fe. Historia, naturaleza y gastronomía en los barrios Candioti Norte y Alvear.";
}

if (!isset($current_page)) {
    $current_page = 'inicio';
}

// Generar token CSRF para formularios
$csrf_token = generarTokenCSRF();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Meta Tags SEO -->
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta name="keywords" content="Santa Fe, turismo, bicicleta, circuito, familia, historia, naturaleza, gastronomía">
    <meta name="author" content="Ruta Rieles & Flores">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <meta property="og:image" content="<?php echo SITE_URL; ?>/assets/images/og-image.jpg">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/assets/images/favicon.ico">
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/responsive.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/animations.css">
    
    <!-- Fuentes de Google -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "TouristAttraction",
        "name": "Ruta Rieles & Flores",
        "description": "<?php echo htmlspecialchars($meta_description); ?>",
        "url": "<?php echo SITE_URL; ?>",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Santa Fe",
            "addressCountry": "AR"
        },
        "offers": {
            "@type": "Offer",
            "price": "2500",
            "priceCurrency": "ARS"
        }
    }
    </script>
</head>
<body class="<?php echo $current_page; ?>-page">
    <!-- Header Principal -->
    <header class="main-header">
        <div class="header-container">
            <!-- Logo -->
            <div class="logo">
                <a href="<?php echo SITE_URL; ?>/inicio" class="logo-link">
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
                        <a href="<?php echo SITE_URL; ?>/inicio" class="nav-link">
                            <i class="fas fa-home"></i>
                            Inicio
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'circuito' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/circuito" class="nav-link">
                            <i class="fas fa-route"></i>
                            El Circuito
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'paradas' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/paradas" class="nav-link">
                            <i class="fas fa-map-marker-alt"></i>
                            Paradas
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'juegos' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/juegos" class="nav-link">
                            <i class="fas fa-gamepad"></i>
                            Juegos
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'gastronomia' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/gastronomia" class="nav-link">
                            <i class="fas fa-utensils"></i>
                            Gastronomía
                        </a>
                    </li>
                    <li class="nav-item <?php echo $current_page == 'reservas' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/reservas" class="nav-link highlight">
                            <i class="fas fa-calendar-check"></i>
                            Reservas
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Menú Mobile -->
            <div class="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <!-- Menú Móvil -->
    <div class="mobile-menu-overlay">
        <nav class="mobile-nav">
            <ul class="mobile-nav-list">
                <li><a href="<?php echo SITE_URL; ?>/inicio">Inicio</a></li>
                <li><a href="<?php echo SITE_URL; ?>/circuito">El Circuito</a></li>
                <li><a href="<?php echo SITE_URL; ?>/paradas">Paradas</a></li>
                <li><a href="<?php echo SITE_URL; ?>/juegos">Juegos</a></li>
                <li><a href="<?php echo SITE_URL; ?>/gastronomia">Gastronomía</a></li>
                <li><a href="<?php echo SITE_URL; ?>/reservas" class="highlight">Reservas</a></li>
            </ul>
        </nav>
    </div>

    <!-- Contenido Principal -->
    <main class="main-content">
