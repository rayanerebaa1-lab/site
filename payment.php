<?php
session_start();
require_once 'config_produits.php';

// Vérifier si le panier n'est pas vide
if (empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit();
}

// Calculer le total
$total = 0;
$articles_panier = [];
foreach ($_SESSION['panier'] as $id => $quantite) {
    if (isset($produits[$id])) {
        $total += $produits[$id]['prix'] * $quantite;
        $articles_panier[] = [
            'produit' => $produits[$id],
            'quantite' => $quantite
        ];
    }
}

$nb_articles_panier = array_sum($_SESSION['panier']);

// Traitement du paiement
$payment_success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simuler le paiement (toujours réussi pour la démo)
    $payment_success = true;
    
    // Générer un numéro de commande
    $order_number = 'CMD-' . date('YmdHis') . '-' . rand(1000, 9999);
    $_SESSION['last_order'] = [
        'number' => $order_number,
        'total' => $total,
        'date' => date('d/m/Y H:i'),
        'articles' => $articles_panier
    ];
    
    // Vider le panier
    $_SESSION['panier'] = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - Ma Boutique</title>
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
                            <?php if (!$payment_success && $nb_articles_panier > 0): ?>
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
        <?php if ($payment_success): ?>
            <!-- Confirmation de paiement -->
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="alert alert-success text-center" role="alert">
                        <h2 class="alert-heading">✓ Paiement réussi !</h2>
                        <p class="lead">Merci pour votre commande !</p>
                        <hr>
                        <p><strong>Numéro de commande :</strong> <?php echo $_SESSION['last_order']['number']; ?></p>
                        <p><strong>Date :</strong> <?php echo $_SESSION['last_order']['date']; ?></p>
                        <p><strong>Montant total :</strong> <?php echo number_format($_SESSION['last_order']['total'], 2, ',', ' '); ?> €</p>
                    </div>
                    
                    <div class="card shadow">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Récapitulatif de votre commande</h4>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Prix</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION['last_order']['articles'] as $item): ?>
                                        <tr>
                                            <td><?php echo $item['produit']['nom']; ?></td>
                                            <td><?php echo $item['quantite']; ?></td>
                                            <td><?php echo number_format($item['produit']['prix'] * $item['quantite'], 2, ',', ' '); ?> €</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">Total</th>
                                        <th><?php echo number_format($_SESSION['last_order']['total'], 2, ',', ' '); ?> €</th>
                                    </tr>
                                </tfoot>
                            </table>
                            
                            <div class="alert alert-info mt-4">
                                <p class="mb-0">📧 Un email de confirmation a été envoyé à votre adresse.</p>
                                <p class="mb-0">📦 Votre commande sera livrée sous 3-5 jours ouvrés.</p>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Formulaire de paiement -->
            <div class="row">
                <div class="col-md-8">
                    <h2 class="mb-4">Paiement</h2>
                    
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Informations de paiement</h4>
                            
                            <form method="POST" action="payment.php">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="prenom" class="form-label">Prénom</label>
                                        <input type="text" class="form-control" id="prenom" name="prenom" required value="<?php echo htmlspecialchars($_SESSION['user_prenom'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control" id="nom" name="nom" required value="<?php echo htmlspecialchars($_SESSION['user_nom'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="adresse" class="form-label">Adresse de livraison</label>
                                    <input type="text" class="form-control" id="adresse" name="adresse" required placeholder="123 rue de la Paix">
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="code_postal" class="form-label">Code postal</label>
                                        <input type="text" class="form-control" id="code_postal" name="code_postal" required placeholder="75000">
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <label for="ville" class="form-label">Ville</label>
                                        <input type="text" class="form-control" id="ville" name="ville" required placeholder="Paris">
                                    </div>
                                </div>
                                
                                <hr class="my-4">
                                
                                <h5 class="mb-3">Carte bancaire</h5>
                                
                                <div class="mb-3">
                                    <label for="card_number" class="form-label">Numéro de carte</label>
                                    <input type="text" class="form-control" id="card_number" name="card_number" required placeholder="1234 5678 9012 3456" maxlength="19">
                                    <div class="form-text">Mode démo : utilisez n'importe quel numéro</div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="card_expiry" class="form-label">Date d'expiration</label>
                                        <input type="text" class="form-control" id="card_expiry" name="card_expiry" required placeholder="MM/AA">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="card_cvv" class="form-label">CVV</label>
                                        <input type="text" class="form-control" id="card_cvv" name="card_cvv" required placeholder="123" maxlength="3">
                                    </div>
                                </div>
                                
                                <div class="alert alert-warning" role="alert">
                                    ⚠️ <strong>Mode démo :</strong> Aucune transaction réelle ne sera effectuée. Utilisez des données fictives.
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        Payer <?php echo number_format($total, 2, ',', ' '); ?> €
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Récapitulatif de la commande -->
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Récapitulatif</h4>
                            
                            <?php foreach ($articles_panier as $item): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?php echo $item['produit']['nom']; ?> (x<?php echo $item['quantite']; ?>)</span>
                                    <span><?php echo number_format($item['produit']['prix'] * $item['quantite'], 2, ',', ' '); ?> €</span>
                                </div>
                            <?php endforeach; ?>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sous-total</span>
                                <span><?php echo number_format($total, 2, ',', ' '); ?> €</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Livraison</span>
                                <span class="text-success">Gratuite</span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between">
                                <strong>Total</strong>
                                <strong class="text-success"><?php echo number_format($total, 2, ',', ' '); ?> €</strong>
                            </div>
                        </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
