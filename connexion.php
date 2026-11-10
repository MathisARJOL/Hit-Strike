<?php
// 1. On inclut les fonctions pour vérifier la connexion
require_once 'fonction.php';

$message = "";
$classeMessage = "";

// 2. Traitement du formulaire de connexion
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $mdp = $_POST['mdp'] ?? '';

    // Appel de la fonction de connexion présente dans fonction.php
    $resultat = connecterUtilisateur($email, $mdp);

    $message = $resultat['message'];
    $classeMessage = $resultat['statut'] === "ok" ? "ok" : "erreur";

    // Si la connexion réussit, on redirige vers l'accueil après 2 secondes
    if ($resultat['statut'] === "ok") {
        header("Refresh: 2; url=index.php");
    }
}
?>
<?php include 'includes/header.php'; ?>
<main>
    <section class="box2">
        <h1>Connexion</h1>
    </section>
    <section class="box box-form">
        <!-- Affichage dynamique du message de succès ou d'erreur -->
        <p id="message" class="<?php echo $classeMessage; ?>">
            <?php echo $message; ?>
        </p>
        
        <!-- Ajout de la méthode POST et des attributs name obligatoires pour PHP -->
        <form id="form-connexion" method="POST" action="connexion.php">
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
<script src="script.js"></script>
</body>
</html>
