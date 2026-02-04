<?php
session_start();
require_once 'config_produits.php';

// Vérifier si un ID de produit est fourni
if (!isset($_GET['id']) || !isset($produits[$_GET['id']])) {
    header('Location: index.php');
    exit();
}

$produit_id = (int)$_GET['id'];
$produit = $produits[$produit_id];

// Calculer le nombre d'articles dans le panier
$nb_articles_panier = isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $produit['nom']; ?> - Ma Boutique</title>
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
                        <a class="nav-link" href="index.php">Accueil</a>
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
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item active"><?php echo $produit['nom']; ?></li>
            </ol>
        </nav>

        <div class="row">
            <!-- Image du produit -->
            <div class="col-md-6">
                <img src="<?php echo $produit['image']; ?>" class="img-fluid rounded shadow" alt="<?php echo $produit['nom']; ?>">
            </div>

            <!-- Détails du produit -->
            <div class="col-md-6">
                <h1 class="mb-3"><?php echo $produit['nom']; ?></h1>
                
                <div class="mb-3">
                    <span class="badge bg-success">En stock (<?php echo $produit['stock']; ?> disponibles)</span>
                </div>

                <h2 class="text-success mb-4"><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</h2>

                <p class="lead"><?php echo $produit['description_longue']; ?></p>

                <form action="ajouter_panier.php" method="POST" class="mb-4">
                    <input type="hidden" name="produit_id" value="<?php echo $produit['id']; ?>">
                    <input type="hidden" name="redirect" value="detail">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            🛒 Ajouter au panier
                        </button>
                    </div>
                </form>

                <hr>

                <h4 class="mb-3">Caractéristiques</h4>
                <ul class="list-group list-group-flush">
                    <?php foreach ($produit['caracteristiques'] as $carac): ?>
                        <li class="list-group-item">✓ <?php echo $carac; ?></li>
                    <?php endforeach; ?>
                </ul>

                <div class="alert alert-info mt-4" role="alert">
                    <strong>Livraison gratuite</strong> pour toute commande supérieure à 50€
                </div>
            </div>
        </div>

        <!-- Produits similaires -->
        <div class="mt-5">
            <h3 class="mb-4">Produits similaires</h3>
            <div class="row g-4">
                <?php 
                $count = 0;
                foreach ($produits as $p): 
                    if ($p['id'] != $produit_id && $count < 3):
                        $count++;
                ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo $p['image']; ?>" class="card-img-top" alt="<?php echo $p['nom']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $p['nom']; ?></h5>
                                <p class="text-muted"><?php echo $p['description']; ?></p>
                                <p class="h5 text-success"><?php echo number_format($p['prix'], 2, ',', ' '); ?> €</p>
                                <a href="produit.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-primary w-100">Voir le produit</a>
                            </div>
                        </div>
                    </div>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2024 Ma Boutique. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
