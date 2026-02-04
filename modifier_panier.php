<?php
session_start();

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produit_id']) && isset($_POST['action'])) {
    $produit_id = (int)$_POST['produit_id'];
    $action = $_POST['action'];
    
    // Initialiser le panier s'il n'existe pas
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    
    // Traiter l'action
    switch ($action) {
        case 'augmenter':
            if (isset($_SESSION['panier'][$produit_id])) {
                $_SESSION['panier'][$produit_id]++;
            }
            break;
            
        case 'diminuer':
            if (isset($_SESSION['panier'][$produit_id])) {
                $_SESSION['panier'][$produit_id]--;
                // Supprimer le produit si la quantité est 0
                if ($_SESSION['panier'][$produit_id] <= 0) {
                    unset($_SESSION['panier'][$produit_id]);
                }
            }
            break;
            
        case 'supprimer':
            if (isset($_SESSION['panier'][$produit_id])) {
                unset($_SESSION['panier'][$produit_id]);
            }
            break;
    }
    
    // Rediriger vers le panier
    header('Location: panier.php');
    exit();
} else {
    // Si accès direct, rediriger vers le panier
    header('Location: panier.php');
    exit();
}
?>
