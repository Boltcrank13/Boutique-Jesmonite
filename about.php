<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me - Mon Site Personnel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php">Mon Site</a>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">Accueil</a>
                </li>
                <li class="nav-item">
                    <a href="about.php" class="nav-link active">About Me</a>
                </li>
                <li class="nav-item">
                    <a href="creations.php" class="nav-link">Mes créations</a>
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
                <h1>About Me</h1>
                <p>Découvrez mon parcours et mes passions</p>
            </div>
        </section>

        <section class="about-content">
            <div class="container">
                <div class="about-grid">
                    <div class="about-text">
                        <h2>Mon histoire</h2>
                        <p>Passionné par la création depuis mon plus jeune âge, j'ai toujours été attiré par l'art et l'innovation. Mon parcours m'a mené à explorer différents domaines créatifs, de la conception graphique au développement web.</p>
                        
                        <p>J'aime relever des défis et créer des solutions originales qui marquent les esprits. Chaque projet est pour moi une opportunité d'apprendre et de grandir.</p>
                        
                        <h3>Mes compétences</h3>
                        <ul class="skills-list">
                            <li>Développement web (HTML, CSS, PHP, JavaScript)</li>
                            <li>Design graphique et UI/UX</li>
                            <li>Photographie et retouche d'image</li>
                            <li>Gestion de projet</li>
                            <li>Communication et marketing</li>
                        </ul>
                    </div>
                    
                    <div class="about-image">
                        <div class="image-placeholder">
                            <p>Photo de profil</p>
                        </div>
                    </div>
                </div>

                <div class="timeline">
                    <h2>Mon parcours</h2>
                    <div class="timeline-item">
                        <div class="timeline-date">2020 - Présent</div>
                        <div class="timeline-content">
                            <h3>Freelance Designer & Developer</h3>
                            <p>Création de sites web et d'identités visuelles pour diverses entreprises et particuliers.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">2018 - 2020</div>
                        <div class="timeline-content">
                            <h3>Formation en Design Digital</h3>
                            <p>Apprentissage des techniques de design moderne et des outils numériques.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">2015 - 2018</div>
                        <div class="timeline-content">
                            <h3>Débuts dans la création</h3>
                            <p>Premiers pas dans le monde de la création numérique et du design.</p>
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
