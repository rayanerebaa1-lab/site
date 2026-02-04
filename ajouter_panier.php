<?php
session_start();

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produit_id'])) {
    $produit_id = (int)$_POST['produit_id'];
    $redirect = $_POST['redirect'] ?? 'index';
    
    // Initialiser le panier s'il n'existe pas
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    
    // Ajouter ou incrémenter la quantité du produit
    if (isset($_SESSION['panier'][$produit_id])) {
        $_SESSION['panier'][$produit_id]++;
    } else {
        $_SESSION['panier'][$produit_id] = 1;
    }
    
    // Rediriger en fonction de la source
    if ($redirect === 'detail') {
        header('Location: produit.php?id=' . $produit_id . '&ajout=success');
    } else {
        header('Location: index.php?ajout=success');
    }
    exit();
} else {
    // Si accès direct, rediriger vers l'accueil
    header('Location: index.php');
    exit();
}
?>
