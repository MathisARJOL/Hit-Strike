<?php


require_once 'fonction.php';

$message = "";
$classeMessage = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifierTokenCSRF($_POST['csrf_token'] ?? '')) {
        $message = "Erreur de sécurité (jeton invalide). Veuillez recharger la page.";
        $classeMessage = "erreur";
    } else {
        $email = $_POST['email'] ?? '';
        $mdp = $_POST['mdp'] ?? '';

        $resultat = connecterUtilisateur($email, $mdp);

        $message = $resultat['message'];
        $classeMessage = $resultat['statut'] === "ok" ? "ok" : "erreur";

        if ($resultat['statut'] === "ok") {
            header("Refresh: 1; url=index.php");
        }
    }
}

?>
<?php $titre = 'Connexion'; include 'includes/header.php'; ?>
<main>
    <section class="box2">
        <h1>Connexion</h1>
    </section>
    <section class="box box-form">
        <!-- Affichage dynamique du message de succès ou d'erreur -->
        <p id="message" class="<?php echo $classeMessage; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
        
        <!-- Ajout de la méthode POST et des attributs name obligatoires pour PHP -->
        <form id="form-connexion" method="POST" action="connexion.php">
            <input type="hidden" name="csrf_token" value="<?php echo genererTokenCSRF(); ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autofocus>
            
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" required>
            
            <button type="submit" class="bouton">Se connecter</button>
        </form>
        <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
