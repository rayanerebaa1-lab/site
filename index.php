<?php
session_start();
require_once 'config_produits.php';

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Initialiser un compte test si aucun utilisateur n'existe
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [
        999 => [
            'id' => 999,
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test@example.com',
            'password' => password_hash('test123', PASSWORD_DEFAULT)
        ]
    ];
}

// Calculer le nombre d'articles dans le panier
$nb_articles_panier = array_sum($_SESSION['panier']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Boutique - Accueil</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">🛍️ Ma Boutique</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Accueil</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <span class="nav-link">Bonjour, <?php echo htmlspecialchars($_SESSION['user_prenom']); ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Déconnexion</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Inscription</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="panier.php">
                            🛒 Panier
                            <?php if ($nb_articles_panier > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $nb_articles_panier; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5">
        <h2 class="mb-4">Nos Produits</h2>
        
        <div class="row g-4">
            <?php foreach ($produits as $produit): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo $produit['image']; ?>" class="card-img-top" alt="<?php echo $produit['nom']; ?>" style="height: 250px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $produit['nom']; ?></h5>
                            <p class="card-text text-muted"><?php echo $produit['description']; ?></p>
                            <p class="h4 text-success mt-auto"><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</p>
                            <div class="d-grid gap-2">
                                <a href="produit.php?id=<?php echo $produit['id']; ?>" class="btn btn-outline-primary">Voir les détails</a>
                                <form action="ajouter_panier.php" method="POST">
                                    <input type="hidden" name="produit_id" value="<?php echo $produit['id']; ?>">
                                    <button type="submit" class="btn btn-primary w-100">Ajouter au panier</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2024 Ma Boutique. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
