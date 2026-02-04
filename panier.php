<?php
session_start();
require_once 'config_produits.php';

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Calculer le total du panier
$total = 0;
foreach ($_SESSION['panier'] as $id => $quantite) {
    if (isset($produits[$id])) {
        $total += $produits[$id]['prix'] * $quantite;
    }
}

$nb_articles_panier = array_sum($_SESSION['panier']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - Ma Boutique</title>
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
                        <a class="nav-link active position-relative" href="panier.php">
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
        <h2 class="mb-4">Mon Panier</h2>
        
        <?php if (empty($_SESSION['panier'])): ?>
            <div class="alert alert-info text-center" role="alert">
                <h4 class="alert-heading">Votre panier est vide 🛒</h4>
                <p class="mb-3">Vous n'avez pas encore ajouté de produits.</p>
                <a href="index.php" class="btn btn-primary">Continuer mes achats</a>
            </div>
        <?php else: ?>
            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Produit</th>
                            <th>Nom</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['panier'] as $id => $quantite): ?>
                            <?php if (isset($produits[$id])): ?>
                                <?php $produit = $produits[$id]; ?>
                                <?php $sous_total = $produit['prix'] * $quantite; ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo $produit['image']; ?>" alt="<?php echo $produit['nom']; ?>" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <a href="produit.php?id=<?php echo $produit['id']; ?>" class="text-decoration-none">
                                            <?php echo $produit['nom']; ?>
                                        </a>
                                    </td>
                                    <td><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <form action="modifier_panier.php" method="POST" class="d-inline">
                                                <input type="hidden" name="produit_id" value="<?php echo $id; ?>">
                                                <input type="hidden" name="action" value="diminuer">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">-</button>
                                            </form>
                                            <span class="fw-bold"><?php echo $quantite; ?></span>
                                            <form action="modifier_panier.php" method="POST" class="d-inline">
                                                <input type="hidden" name="produit_id" value="<?php echo $id; ?>">
                                                <input type="hidden" name="action" value="augmenter">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="fw-bold"><?php echo number_format($sous_total, 2, ',', ' '); ?> €</td>
                                    <td>
                                        <form action="modifier_panier.php" method="POST">
                                            <input type="hidden" name="produit_id" value="<?php echo $id; ?>">
                                            <input type="hidden" name="action" value="supprimer">
                                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title">Résumé de la commande</h4>
                    <h3 class="text-success my-3">Total : <?php echo number_format($total, 2, ',', ' '); ?> €</h3>
                    <div class="d-flex gap-2">
                        <a href="index.php" class="btn btn-secondary">Continuer mes achats</a>
                        <a href="payment.php" class="btn btn-success">Procéder au paiement</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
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
