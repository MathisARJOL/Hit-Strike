<?php
// 1. On inclut ton fichier de fonctions SQL (qui s'appelle 'fonction.php' dans ton projet)
require_once 'fonction.php';

$message = "";
$classeMessage = "";

// 2. On traite les données si le formulaire est soumis

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifierTokenCSRF($_POST['csrf_token'] ?? '')) {
        $message = "Erreur de sécurité (jeton invalide). Veuillez recharger la page.";
        $classeMessage = "erreur";
    } else {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $naissance = $_POST['naissance'] ?? '';
        $mdp = $_POST['mdp'] ?? '';
        $mdp2 = $_POST['mdp2'] ?? '';

        $resultat = inscrireUtilisateur($nom, $prenom, $email, $naissance, $mdp, $mdp2);

        $message = $resultat['message'];
        $classeMessage = $resultat['statut'] === "ok" ? "ok" : "erreur";

        if ($resultat['statut'] === "ok") {
            header("Refresh: 2; url=connexion.php");
        }
    }
}

?>
<?php $titre = 'Inscription'; include 'includes/header.php'; ?>
<main>
    <section class="box2">
        <h1>Créer un compte</h1>
    </section>
    
    <section class="box box-form">
        <!-- 3. Affichage dynamique du message PHP de succès ou d'erreur -->
        <p id="message" class="<?php echo $classeMessage; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
        
        <!-- 4. Ajout de method="POST" pour envoyer les données de manière sécurisée -->
        <form id="form-inscription" method="POST" action="inscription.php">
            <input type="hidden" name="csrf_token" value="<?php echo genererTokenCSRF(); ?>">

            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required>

            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="naissance">Date de naissance</label>
            <div class="conteneur-date">
                <!-- Correction de l'id ici pour correspondre à "naissance" -->
                <input type="date" onclick="this.showPicker()" id="naissance" name="naissance" required>
            </div>

            <label for="mdp">Mot de passe (8 caractères minimum)</label>
            <input type="password" id="mdp" name="mdp" required>

            <label for="mdp2">Confirmer le mot de passe</label>
            <input type="password" id="mdp2" name="mdp2" required>

            <button type="submit" class="bouton">Créer mon compte</button>
        </form>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
