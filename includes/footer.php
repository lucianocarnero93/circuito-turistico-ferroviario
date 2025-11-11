<?php
/**
 * Footer de la aplicación Ruta Rieles & Flores
 */
?>
    </main>

    <!-- Footer Principal -->
    <footer class="main-footer">
        <div class="footer-container">
            <!-- Sección Información -->
            <div class="footer-section">
                <div class="footer-logo">
                    <div class="logo-icon">🚴‍♂️</div>
                    <div class="footer-logo-text">
                        <h3>Ruta Rieles & Flores</h3>
                        <p>Descubrí Santa Fe en bicicleta</p>
                    </div>
                </div>
                <p class="footer-description">
                    Un circuito turístico único que combina historia, naturaleza y gastronomía 
                    en los barrios Candioti Norte y Alvear de Santa Fe.
                </p>
                <div class="footer-social">
                    <a href="#" class="social-link" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Sección Enlaces Rápidos -->
            <div class="footer-section">
                <h4>Enlaces Rápidos</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo SITE_URL; ?>/inicio">Inicio</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/circuito">El Circuito</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/paradas">Paradas Turísticas</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/juegos">Juegos Interactivos</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/gastronomia">Gastronomía</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/reservas">Reservar Tour</a></li>
                </ul>
            </div>

            <!-- Sección Contacto -->
            <div class="footer-section">
                <h4>Contacto</h4>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Estación Belgrano, Santa Fe, Argentina</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+54 342 123-4567</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span><?php echo SITE_EMAIL; ?></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Lunes a Domingo 8:00 - 20:00</span>
                    </div>
                </div>
            </div>

            <!-- Sección Newsletter -->
            <div class="footer-section">
                <h4>Newsletter</h4>
                <p>Suscribite para recibir novedades y promociones.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="input-group">
                        <input type="email" name="email" placeholder="tu@email.com" required>
                        <button type="submit" class="btn-newsletter">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-bottom-container">
                <div class="footer-copyright">
                    <p>&copy; <?php echo date('Y'); ?> Ruta Rieles & Flores. Todos los derechos reservados.</p>
                </div>
                <div class="footer-legal">
                    <a href="/privacidad">Política de Privacidad</a>
                    <a href="/terminos">Términos y Condiciones</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts JavaScript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <!-- Scripts específicos por página -->
    <?php if (isset($load_map) && $load_map): ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/map.js"></script>
    <?php endif; ?>
    
    <?php if (isset($load_games) && $load_games): ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/games.js"></script>
    <?php endif; ?>
    
    <?php if (isset($load_qr) && $load_qr): ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/qr-scanner.js"></script>
    <?php endif; ?>

    <!-- Script de inicialización -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar componentes comunes
        initMobileMenu();
        initNewsletter();
        
        // Mostrar mensajes de PHP si existen
        <?php if (isset($_SESSION['mensaje'])): ?>
            mostrarMensaje('<?php echo $_SESSION['mensaje']['texto']; ?>', '<?php echo $_SESSION['mensaje']['tipo']; ?>');
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>
    });

    function initMobileMenu() {
        const toggle = document.querySelector('.mobile-menu-toggle');
        const overlay = document.querySelector('.mobile-menu-overlay');
        
        if (toggle && overlay) {
            toggle.addEventListener('click', function() {
                this.classList.toggle('active');
                overlay.classList.toggle('active');
                document.body.classList.toggle('menu-open');
            });
        }
    }

    function initNewsletter() {
        const form = document.getElementById('newsletterForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                // Aquí iría la lógica AJAX para el newsletter
                alert('¡Gracias por suscribirte!');
                form.reset();
            });
        }
    }

    function mostrarMensaje(texto, tipo = 'success') {
        // Crear y mostrar notificación
        const notification = document.createElement('div');
        notification.className = `notification ${tipo}`;
        notification.textContent = texto;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }
    </script>
</body>
</html>
