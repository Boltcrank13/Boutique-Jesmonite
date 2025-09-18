<?php
$message = '';
$messageType = '';

if ($_POST) {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message_text = htmlspecialchars($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $message = 'Veuillez remplir tous les champs.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Veuillez entrer une adresse email valide.';
        $messageType = 'error';
    } else {
        // Ici vous pouvez ajouter l'envoi d'email ou la sauvegarde en base de données
        $message = 'Votre message a été envoyé avec succès ! Je vous répondrai bientôt.';
        $messageType = 'success';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Créations Jesmonite</title>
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
                    <a href="panier.php" class="nav-link">Panier <span class="cart-count">0</span></a>
                </li>
                <li class="nav-item">
                    <a href="contact.php" class="nav-link active">Contact</a>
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
                <h1>Contact</h1>
                <p>N'hésitez pas à me contacter pour toute collaboration</p>
            </div>
        </section>

        <section class="contact-content">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-info">
                        <h2>Informations de contact</h2>
                        <div class="contact-item">
                            <h3>Email</h3>
                            <p>contact@monsite.com</p>
                        </div>
                        <div class="contact-item">
                            <h3>Téléphone</h3>
                            <p>+33 1 23 45 67 89</p>
                        </div>
                        <div class="contact-item">
                            <h3>Adresse</h3>
                            <p>123 Rue de la Création<br>75001 Paris, France</p>
                        </div>
                        <div class="contact-item">
                            <h3>Horaires</h3>
                            <p>Lun - Ven: 9h00 - 18h00<br>Sam: 10h00 - 16h00</p>
                        </div>
                    </div>

                    <div class="contact-form-container">
                        <h2>Envoyez-moi un message</h2>
                        
                        <?php if ($message): ?>
                            <div class="message <?php echo $messageType; ?>">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form class="contact-form" method="POST" action="contact.php">
                            <div class="form-group">
                                <label for="name">Nom *</label>
                                <input type="text" id="name" name="name" required 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="subject">Sujet *</label>
                                <input type="text" id="subject" name="subject" required 
                                       value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea id="message" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            </div>

                            <button type="submit" class="submit-btn">Envoyer le message</button>
                        </form>
                    </div>
                </div>

                <div class="social-section">
                    <h2>Suivez-moi sur les réseaux sociaux</h2>
                    <div class="social-links-large">
                        <a href="#" class="social-link-large">
                            <span>LinkedIn</span>
                        </a>
                        <a href="#" class="social-link-large">
                            <span>GitHub</span>
                        </a>
                        <a href="#" class="social-link-large">
                            <span>Twitter</span>
                        </a>
                        <a href="#" class="social-link-large">
                            <span>Instagram</span>
                        </a>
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
</body>
</html>
