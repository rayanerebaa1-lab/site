<?php
session_start();

// Supprimer les variables de session utilisateur
unset($_SESSION['user_id']);
unset($_SESSION['user_nom']);
unset($_SESSION['user_prenom']);
unset($_SESSION['user_email']);

// Rediriger vers l'accueil
header('Location: index.php');
exit();
?>
