<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// On vide et on détruit la session pour déconnecter l'utilisateur
$_SESSION = array();
session_destroy();

// Redirection immédiate vers la page d'accueil
header("Location: index.php");
exit();
?>
