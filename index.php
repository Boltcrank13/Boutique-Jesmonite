<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Créations Jesmonite</title>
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
                    <a href="index.php" class="nav-link active">Accueil</a>
                </li>
                <li class="nav-item">
                    <a href="creations.php" class="nav-link">Mes créations</a>
                </li>
                <li class="nav-item">
                    <a href="panier.php" class="nav-link">Panier <span class="cart-count">0</span></a>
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
        <section class="hero">
            <div class="hero-content">
                <h1>Créations en Jesmonite</h1>
                <p>Découvrez l'art de la jesmonite : des pièces uniques, élégantes et durables</p>
                <a href="creations.php" class="cta-button">Voir mes créations</a>
            </div>
        </section>

        <section class="featured-products">
            <div class="container">
                <h2>Produits en vedette</h2>
                <div class="products-grid">
                    <div class="product-card">
                        <div class="product-image">
                            <div class="image-placeholder">Vase Jesmonite</div>
                        </div>
                        <div class="product-info">
                            <h3>Vase Moderne</h3>
                            <p class="product-price">45€</p>
                            <button class="add-to-cart" data-product="vase-moderne" data-price="45">Ajouter au panier</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <div class="product-image">
                            <div class="image-placeholder">Bougeoir Jesmonite</div>
                        </div>
                        <div class="product-info">
                            <h3>Bougeoir Élégant</h3>
                            <p class="product-price">32€</p>
                            <button class="add-to-cart" data-product="bougeoir-elegant" data-price="32">Ajouter au panier</button>
                        </div>
                    </div>
                    <div class="product-card">
                        <div class="product-image">
                            <div class="image-placeholder">Cendrier Jesmonite</div>
                        </div>
                        <div class="product-info">
                            <h3>Cendrier Design</h3>
                            <p class="product-price">28€</p>
                            <button class="add-to-cart" data-product="cendrier-design" data-price="28">Ajouter au panier</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-jesmonite">
            <div class="container">
                <h2>Qu'est-ce que la Jesmonite ?</h2>
                <div class="about-content">
                    <div class="about-text">
                        <p>La jesmonite est un matériau composite moderne qui allie la beauté du marbre à la légèreté et la durabilité. Chaque pièce est unique, moulée à la main avec soin et attention.</p>
                        <ul class="jesmonite-features">
                            <li>✓ Matériau écologique et durable</li>
                            <li>✓ Résistant à l'eau et aux taches</li>
                            <li>✓ Chaque pièce est unique</li>
                            <li>✓ Facile d'entretien</li>
                        </ul>
                    </div>
                    <div class="about-image">
                        <div class="image-placeholder">Processus de création</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Contact</h3>
                <p>Email: contact@monsite.com</p>
                <p>Téléphone: +33 1 23 45 67 89</p>
            </div>
            <div class="footer-section">
                <h3>Suivez-moi</h3>
                <div class="social-links">
                    <a href="#" class="social-link">LinkedIn</a>
                    <a href="#" class="social-link">GitHub</a>
                    <a href="#" class="social-link">Twitter</a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul class="footer-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="about.php">About Me</a></li>
                    <li><a href="creations.php">Mes créations</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Mon Site Personnel. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
