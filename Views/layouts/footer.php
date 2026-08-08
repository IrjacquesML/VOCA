</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section footer-section--brand">
                <a href="<?= BASE_URL ?>index.php" class="footer-brand">
                    <img src="<?= IMAGES_URL ?>voca_logo.png" alt="Logo VOCA" class="footer-logo">
                    <span class="footer-brand__name">VOCA</span>
                </a>
                <p>Victimes d'Oppressions, Catastrophes et Atrocités</p>
                <p>Depuis 2004, nous œuvrons pour soulager les souffrances humaines et reconstruire des vies.</p>
            </div>

            <div class="footer-section">
                <h4>Liens rapides</h4>
                <ul>
                    <li><a href="<?= BASE_URL ?>index.php?route=about">À propos</a></li>
                    <li><a href="<?= BASE_URL ?>index.php?route=news">Actualités</a></li>
                    <li><a href="<?= BASE_URL ?>index.php?route=contact">Contact</a></li>
                    <li><a href="#donate">Faire un don</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contact</h4>
                <p>Email:</p>
                <p><a href="mailto:ikovocardc@gmail.com">ikovocardc@gmail.com</a></p>
                <p><a href="mailto:voca@ong.org">voca@ong.org</a></p>
                <p><a href="mailto:dirg@voca.org">dirg@voca.org</a></p>
                <p>Téléphone: +243814733000</p>
                <p>Adresse: 59 Avenue Mont Virunga, KINSHASA-GOMBE<br>RDC</p>
            </div>

            <div class="footer-section">
                <h4>Suivez-nous</h4>
                <div class="social-links">
                    <a href="#" aria-label="Facebook">Facebook</a>
                    <a href="#" aria-label="Twitter">Twitter</a>
                    <a href="#" aria-label="LinkedIn">LinkedIn</a>
                    <a href="#" aria-label="Instagram">Instagram</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> VOCA. Tous droits réservés.</p>
            <a href="<?= BASE_URL ?>index.php?route=admin/login" class="footer-admin-link">Admin</a>
        </div>
    </div>
</footer>

<!-- JavaScript -->
<script src="<?= ASSETS_URL ?>js/main.js"></script>
</body>

</html>
