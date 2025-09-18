# Créations Jesmonite - Site E-commerce

Un site e-commerce moderne et responsive pour vendre des créations en jesmonite, créé avec HTML, CSS, PHP et JavaScript.

## Pages disponibles

- **Accueil** (`index.php`) - Page d'accueil avec produits en vedette
- **Mes créations** (`creations.php`) - Catalogue complet avec filtres par catégorie
- **Panier** (`panier.php`) - Gestion du panier avec calcul des totaux
- **Contact** (`contact.php`) - Formulaire de contact avec validation PHP
- **Administration** (`admin.php`) - Back office pour gérer produits et KPI

## Fonctionnalités

### E-commerce
- **Catalogue produits** avec filtres par catégorie (Vases, Décoration, Utilitaires)
- **Panier intelligent** avec gestion des quantités et calcul automatique des totaux
- **Produits en vedette** sur la page d'accueil
- **Système de notifications** pour les ajouts au panier
- **Responsive design** optimisé pour mobile et desktop

### Back Office
- **Gestion des produits** : ajout, modification, suppression
- **Tableau de bord** avec KPI (visites, ventes, chiffre d'affaires)
- **Authentification simple** pour l'accès admin
- **Interface intuitive** pour la gestion quotidienne

### Design
- **Thème jesmonite** avec focus sur les images produits
- **Design moderne** et élégant
- **Animations CSS** fluides et professionnelles
- **Palette de couleurs** harmonieuse (bleu, blanc, gris)

### Fonctionnalités techniques
- **JavaScript vanilla** pour l'interactivité
- **LocalStorage** pour la persistance du panier
- **Validation PHP** des formulaires
- **Protection XSS** intégrée
- **Code optimisé** pour l'hébergement

## Structure des fichiers

```
/
├── index.php          # Page d'accueil avec produits en vedette
├── creations.php      # Catalogue produits avec filtres
├── panier.php         # Page du panier d'achat
├── contact.php        # Formulaire de contact
├── admin.php          # Back office administration
├── styles.css         # Styles CSS complets
├── script.js          # JavaScript principal
├── cart.js            # Gestion du panier
├── netlify.toml       # Configuration Netlify
├── vercel.json        # Configuration Vercel
└── README.md          # Documentation
```

## Installation

### Option 1 : Hébergement local
1. Placez tous les fichiers dans votre répertoire web
2. Assurez-vous que PHP est activé sur votre serveur
3. Ouvrez `index.php` dans votre navigateur

### Option 2 : Hébergement cloud (Recommandé)

#### Netlify
1. Connectez votre repository GitHub à Netlify
2. Le fichier `netlify.toml` configure automatiquement le déploiement
3. Votre site sera accessible via une URL Netlify

#### Vercel
1. Connectez votre repository à Vercel
2. Le fichier `vercel.json` configure le déploiement PHP
3. Déployez en un clic

## Personnalisation

### Produits
- Modifiez les produits dans `creations.php`
- Ajoutez vos vraies images en remplaçant les placeholders
- Personnalisez les prix et descriptions

### Design
- Couleurs principales dans `styles.css` :
  - `#3498db` - Bleu principal
  - `#2c3e50` - Bleu foncé
  - `#f8f9fa` - Gris clair

### Back Office
- Accédez à `admin.php` (mot de passe : `admin123`)
- Gérez vos produits et consultez les statistiques
- Changez le mot de passe dans `admin.php`

### E-commerce
- Intégrez un système de paiement (Stripe, PayPal)
- Configurez l'envoi d'emails de commande
- Ajoutez une base de données pour les produits

## Responsive Design

Le site s'adapte automatiquement à :
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

## Navigateurs supportés

- Chrome (dernière version)
- Firefox (dernière version)
- Safari (dernière version)
- Edge (dernière version)

## Prochaines étapes

1. **Images** : Remplacez les placeholders par vos vraies images
2. **Contenu** : Personnalisez tous les textes
3. **Email** : Configurez l'envoi d'emails
4. **SEO** : Ajoutez les meta tags et optimisations
5. **Analytics** : Intégrez Google Analytics
6. **Hébergement** : Déployez sur votre serveur web

## Support

Pour toute question ou personnalisation, n'hésitez pas à modifier le code selon vos besoins.