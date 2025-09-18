<?php
session_start();

// Simple authentification (en production, utilisez une vraie authentification)
$admin_password = 'admin123'; // Changez ce mot de passe !

if (!isset($_SESSION['admin_logged_in'])) {
    if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        // Afficher le formulaire de connexion
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Connexion Admin - Jesmonite Art</title>
            <link rel="stylesheet" href="styles.css">
        </head>
        <body>
            <div class="admin-login">
                <div class="login-container">
                    <h2>Connexion Admin</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="password">Mot de passe :</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <button type="submit" class="login-btn">Se connecter</button>
                    </form>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Gestion des actions
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    switch ($action) {
        case 'add_product':
            // Ajouter un produit (simulation - en production, utilisez une base de données)
            $product = [
                'id' => uniqid(),
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'category' => $_POST['category'],
                'image' => $_POST['image']
            ];
            // Ici vous sauvegarderiez en base de données
            break;
            
        case 'logout':
            session_destroy();
            header('Location: admin.php');
            exit;
    }
}

// Récupérer les statistiques (simulation)
$stats = [
    'total_visits' => rand(1000, 5000),
    'total_sales' => rand(50, 200),
    'total_revenue' => rand(5000, 15000),
    'popular_products' => [
        ['name' => 'Vase Moderne Blanc', 'sales' => 25],
        ['name' => 'Bougeoir Élégant', 'sales' => 18],
        ['name' => 'Cendrier Design', 'sales' => 15]
    ]
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Jesmonite Art</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3498db;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #3498db;
            margin-bottom: 10px;
        }
        .admin-tabs {
            display: flex;
            margin-bottom: 20px;
        }
        .tab-btn {
            padding: 10px 20px;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            margin-right: 5px;
            border-radius: 5px 5px 0 0;
        }
        .tab-btn.active {
            background: #3498db;
            color: white;
        }
        .tab-content {
            display: none;
            background: white;
            padding: 20px;
            border-radius: 0 10px 10px 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .tab-content.active {
            display: block;
        }
        .product-form {
            display: grid;
            gap: 15px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Administration - Jesmonite Art</h1>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="logout-btn">Déconnexion</button>
            </form>
        </div>

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['total_visits']); ?></div>
                <div>Visites totales</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_sales']; ?></div>
                <div>Ventes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['total_revenue']); ?>€</div>
                <div>Chiffre d'affaires</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($stats['popular_products']); ?></div>
                <div>Produits actifs</div>
            </div>
        </div>

        <!-- Onglets -->
        <div class="admin-tabs">
            <button class="tab-btn active" onclick="showTab('products')">Gestion des produits</button>
            <button class="tab-btn" onclick="showTab('analytics')">Analytiques</button>
            <button class="tab-btn" onclick="showTab('orders')">Commandes</button>
        </div>

        <!-- Gestion des produits -->
        <div id="products" class="tab-content active">
            <h2>Ajouter un nouveau produit</h2>
            <form method="POST" class="product-form">
                <input type="hidden" name="action" value="add_product">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nom du produit :</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="price">Prix (€) :</label>
                        <input type="number" id="price" name="price" step="0.01" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description :</label>
                    <textarea id="description" name="description" rows="3" required></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Catégorie :</label>
                        <select id="category" name="category" required>
                            <option value="vases">Vases</option>
                            <option value="deco">Décoration</option>
                            <option value="utilitaires">Utilitaires</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="image">URL de l'image :</label>
                        <input type="url" id="image" name="image" placeholder="https://...">
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">Ajouter le produit</button>
            </form>
        </div>

        <!-- Analytiques -->
        <div id="analytics" class="tab-content">
            <h2>Produits les plus vendus</h2>
            <div class="popular-products">
                <?php foreach ($stats['popular_products'] as $product): ?>
                <div class="product-stat">
                    <h4><?php echo $product['name']; ?></h4>
                    <p><?php echo $product['sales']; ?> ventes</p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Commandes -->
        <div id="orders" class="tab-content">
            <h2>Commandes récentes</h2>
            <p>Ici vous pourriez afficher les commandes récentes et leur statut.</p>
            <div class="order-list">
                <div class="order-item">
                    <div class="order-info">
                        <strong>Commande #001</strong>
                        <span>Vase Moderne Blanc x2</span>
                    </div>
                    <div class="order-status">En cours</div>
                </div>
                <div class="order-item">
                    <div class="order-info">
                        <strong>Commande #002</strong>
                        <span>Bougeoir Élégant x1</span>
                    </div>
                    <div class="order-status">Expédiée</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Masquer tous les onglets
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Afficher l'onglet sélectionné
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
