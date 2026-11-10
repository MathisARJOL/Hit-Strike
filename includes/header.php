<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'BDD.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Hit Strike</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a href="index.php"><img src="images/logo_header.jpg" alt="Hit Strike - Airsoft CQB Center"></a>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="terrain.php">Location de terrain</a></li>
            <li><a href="equipements.php">Location d'équipements</a></li>
            
            <?php if (utilisateurConnecte()): ?>
                <!-- S'il est connecté : on montre ses réservations et son compte -->
                <li><a href="reservation.php">Mes réservations</a></li>
                <li><a href="compte.php">Mon compte (<?php echo htmlspecialchars($_SESSION['prenom']); ?>)</a></li>
                <li><a href="deconnexion.php" style="color: var(--erreur);">Déconnexion</a></li>
            <?php else: ?>
                <!-- S'il n'est pas connecté : on montre le bouton Connexion -->
                <li><a href="connexion.php">Connexion</a></li>
                <li><a href="inscription.php">Inscription</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
