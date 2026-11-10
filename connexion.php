<?php include 'includes/header.php'; ?>
<main>
    <section class="box2">
<h1>Connexion</h1>
</section>
<section class="box box-form">
    <p id="message"></p>
    <form id="form-connexion">
        <label for="email">Email</label>
        <input type="email" id="email" required autofocus>
        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" required>
        <button type="submit" class="bouton">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
</section>
</main>
<?php include 'includes/footer.php'; ?>
<script src="script.js"></script>
</body>
</html>
<?php 
function connecterUtilisateur($email, $mdp) {
    global $bdd;
    $email = trim($email);

    // SQL : Récupérer l'utilisateur par son email
    $req = $bdd->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);

}
?>