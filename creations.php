<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes créations - Créations Jesmonite</title>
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
                    <a href="creations.php" class="nav-link active">Mes créations</a>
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
        <section class="page-header">
            <div class="container">
                <h1>Mes créations en Jesmonite</h1>
                <p>Découvrez ma collection de pièces uniques en jesmonite</p>
            </div>
        </section>

        <section class="products-catalog">
            <div class="container">
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">Tous</button>
                    <button class="filter-btn" data-filter="vases">Vases</button>
                    <button class="filter-btn" data-filter="deco">Décoration</button>
                    <button class="filter-btn" data-filter="utilitaires">Utilitaires</button>
                </div>

                <div class="products-grid">
                    <div class="product-card" data-category="vases">
                        <div class="product-image">
                            <div class="image-placeholder">Vase Moderne Blanc</div>
                        </div>
                        <div class="product-info">
                            <h3>Vase Moderne Blanc</h3>
                            <p class="product-description">Vase élégant en jesmonite blanche, parfait pour vos fleurs coupées.</p>
                            <p class="product-price">45€</p>
                            <button class="add-to-cart" data-product="vase-moderne-blanc" data-price="45">Ajouter au panier</button>
                        </div>
                    </div>

                    <div class="product-card" data-category="vases">
                        <div class="product-image">
                            <div class="image-placeholder">Vase Noir Marbré</div>
                        </div>
                        <div class="product-info">
                            <h3>Vase Noir Marbré</h3>
                            <p class="product-description">Vase sophistiqué avec effet marbré noir et blanc.</p>
                            <p class="product-price">52€</p>
                            <button class="add-to-cart" data-product="vase-noir-marbre" data-price="52">Ajouter au panier</button>
                        </div>
                    </div>

                    <div class="product-card" data-category="deco">
                        <div class="product-image">
                            <div class="image-placeholder">Bougeoir Élégant</div>
                        </div>
                        <div class="product-info">
                            <h3>Bougeoir Élégant</h3>
                            <p class="product-description">Bougeoir minimaliste pour créer une ambiance chaleureuse.</p>
                            <p class="product-price">32€</p>
                            <button class="add-to-cart" data-product="bougeoir-elegant" data-price="32">Ajouter au panier</button>
                        </div>
                    </div>

                    <div class="product-card" data-category="utilitaires">
                        <div class="product-image">
                            <div class="image-placeholder">Cendrier Design</div>
                        </div>
                        <div class="product-info">
                            <h3>Cendrier Design</h3>
                            <p class="product-description">Cendrier moderne et fonctionnel pour intérieur et extérieur.</p>
                            <p class="product-price">28€</p>
                            <button class="add-to-cart" data-product="cendrier-design" data-price="28">Ajouter au panier</button>
                        </div>
                    </div>

                    <div class="product-card" data-category="deco">
                        <div class="product-image">
                            <div class="image-placeholder">Sculpture Abstraite</div>
                        </div>
                        <div class="product-info">
                            <h3>Sculpture Abstraite</h3>
                            <p class="product-description">Pièce d'art unique pour sublimer votre intérieur.</p>
                            <p class="product-price">85€</p>
                            <button class="add-to-cart" data-product="sculpture-abstraite" data-price="85">Ajouter au panier</button>
                        </div>
                    </div>

                    <div class="product-card" data-category="utilitaires">
                        <div class="product-image">
                            <div class="image-placeholder">Plateau de Service</div>
                        </div>
                        <div class="product-info">
                            <h3>Plateau de Service</h3>
                            <p class="product-description">Plateau élégant pour présenter vos mets et boissons.</p>
                            <p class="product-price">38€</p>
                            <button class="add-to-cart" data-product="plateau-service" data-price="38">Ajouter au panier</button>
                        </div>
                    </div>

                    <div class="product-card" data-category="vases">
                        <div class="product-image">
                            <div class="image-placeholder">Vase Miniature</div>
                        </div>
                        <div class="product-info">
                            <h3>Vase Miniature</h3>
                            <p class="product-description">Petit vase délicat pour une touche de raffinement.</p>
                            <p class="product-price">22€</p>
                            <button class="add-to-cart" data-product="vase-miniature" data-price="22">Ajouter au panier</button>
                        </div>
                    </div>

                    <div class="product-card" data-category="deco">
                        <div class="product-image">
                            <div class="image-placeholder">Coffret de Rangement</div>
                        </div>
                        <div class="product-info">
                            <h3>Coffret de Rangement</h3>
                            <p class="product-description">Coffret élégant pour organiser vos petits objets précieux.</p>
                            <p class="product-price">65€</p>
                            <button class="add-to-cart" data-product="coffret-rangement" data-price="65">Ajouter au panier</button>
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
