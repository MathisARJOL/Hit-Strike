<?php include 'includes/header.php'; ?>
<main>
    <section class="box2">
<h1>Créer un compte</h1>
</section>
<section class="box box-form">
    <p id="message"></p>
    <form id="form-inscription">
        <label for="nom">Nom</label>
        <input type="text" id="nom" required>
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" required>
        <label for="email">Email</label>
        <input type="email" id="email" required>
        <label for="naissance">Date de naissance</label>
        <div class="conteneur-date">
            <input type="date" onclick="this.showPicker()" id="date_resa" required>
        </div>
        <label for="mdp">Mot de passe (8 caractères minimum)</label>
        <input type="password" id="mdp" required>
        <label for="mdp2">Confirmer le mot de passe</label>
        <input type="password" id="mdp2" required>
        <button type="submit" class="bouton">Créer mon compte</button>
    </form>
</section>
</main>
<?php include 'includes/footer.php'; ?>
<script src="script.js"></script>
</body>
</html>
