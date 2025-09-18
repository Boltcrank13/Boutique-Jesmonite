<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - Créations Jesmonite</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php">Jesmonite Art</a>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">Accueil</a>
                </li>
                <li class="nav-item">
                    <a href="creations.php" class="nav-link">Mes créations</a>
                </li>
                <li class="nav-item">
                    <a href="panier.php" class="nav-link active">Panier <span class="cart-count">0</span></a>
                </li>
                <li class="nav-item">
                    <a href="contact.php" class="nav-link">Contact</a>
                </li>
            </ul>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <section class="page-header">
            <div class="container">
                <h1>Mon panier</h1>
                <p>Révisitez vos articles avant de finaliser votre commande</p>
            </div>
        </section>

        <section class="cart-content">
            <div class="container">
                <div class="cart-container">
                    <div class="cart-items">
                        <div class="cart-empty" id="cart-empty">
                            <div class="empty-cart-icon">🛒</div>
                            <h3>Votre panier est vide</h3>
                            <p>Découvrez nos créations en jesmonite</p>
                            <a href="creations.php" class="cta-button">Voir les créations</a>
                        </div>
                        
                        <div class="cart-items-list" id="cart-items-list" style="display: none;">
                            <!-- Les articles du panier seront ajoutés ici dynamiquement -->
                        </div>
                    </div>

                    <div class="cart-summary" id="cart-summary" style="display: none;">
                        <h3>Résumé de la commande</h3>
                        <div class="summary-line">
                            <span>Sous-total :</span>
                            <span id="subtotal">0€</span>
                        </div>
                        <div class="summary-line">
                            <span>Frais de port :</span>
                            <span id="shipping">5€</span>
                        </div>
                        <div class="summary-line total">
                            <span>Total :</span>
                            <span id="total">0€</span>
                        </div>
                        <button class="checkout-btn" id="checkout-btn">Finaliser la commande</button>
                        <a href="creations.php" class="continue-shopping">Continuer mes achats</a>
                    </div>
                </div>

                <div class="shipping-info">
                    <h3>Informations de livraison</h3>
                    <div class="shipping-options">
                        <div class="shipping-option">
                            <h4>🚚 Livraison standard</h4>
                            <p>5€ - Livraison sous 3-5 jours ouvrés</p>
                        </div>
                        <div class="shipping-option">
                            <h4>⚡ Livraison express</h4>
                            <p>12€ - Livraison sous 24-48h</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Contact</h3>
                <p>Email: contact@jesmonite-art.com</p>
                <p>Téléphone: +33 1 23 45 67 89</p>
            </div>
            <div class="footer-section">
                <h3>Suivez-moi</h3>
                <div class="social-links">
                    <a href="#" class="social-link">Instagram</a>
                    <a href="#" class="social-link">Facebook</a>
                    <a href="#" class="social-link">Pinterest</a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul class="footer-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="creations.php">Mes créations</a></li>
                    <li><a href="panier.php">Panier</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Jesmonite Art. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script src="cart.js"></script>
</body>
</html>
