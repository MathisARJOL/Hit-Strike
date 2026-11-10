<?php
// 1. On inclut ton fichier de fonctions SQL (qui s'appelle 'fonction.php' dans ton projet)
require_once 'fonction.php';

$message = "";
$classeMessage = "";

// 2. On traite les données si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $naissance = $_POST['naissance'] ?? '';
    $mdp = $_POST['mdp'] ?? '';
    $mdp2 = $_POST['mdp2'] ?? '';

    // Appel de la fonction d'inscription
    $resultat = inscrireUtilisateur($nom, $prenom, $email, $naissance, $mdp, $mdp2);

    $message = $resultat['message'];
    $classeMessage = $resultat['statut'] === "ok" ? "ok" : "erreur";

    // Si l'inscription réussit, on redirige vers la page de connexion après 2 secondes
    if ($resultat['statut'] === "ok") {
        header("Refresh: 2; url=connexion.php");
    }
}
?>
<?php include 'includes/header.php'; ?>
<main>
    <section class="box2">
        <h1>Créer un compte</h1>
    </section>
    
    <section class="box box-form">
        <!-- 3. Affichage dynamique du message PHP de succès ou d'erreur -->
        <p id="message" class="<?php echo $classeMessage; ?>">
            <?php echo $message; ?>
        </p>
        
        <!-- 4. Ajout de method="POST" pour envoyer les données de manière sécurisée -->
        <form id="form-inscription" method="POST" action="inscription.php">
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
<script src="script.js"></script>
</body>
</html>






//maitre partout//
<?php
require_once 'BDD.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function utilisateurConnecte() {
    return $_SESSION['connecte'] ?? null;
}






// ---------- Page INSCRIPTION ----------
function inscrireUtilisateur($nom, $prenom, $email, $naissance, $mdp, $mdp2) {
    global $bdd;
    
    $nom = trim($nom);
    $prenom = trim($prenom);
    $email = trim($email);

 
    $dateNaissance = new DateTime($naissance);
    $aujourdhui = new DateTime();
    $age = $aujourdhui->diff($dateNaissance)->y;









    $req = $bdd->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);
    $dejaPris = $req->fetch();






    if ($age < 18) {
        return ["statut" => "erreur", "message" => "L'accès est réservé aux personnes majeures."];
    }
    if (strlen($mdp) < 8) {
        return ["statut" => "erreur", "message" => "Le mot de passe doit faire au moins 8 caractères."];
    }
    if ($mdp !== $mdp2) {
        return ["statut" => "erreur", "message" => "Les deux mots de passe sont différents."];
    }
    if ($dejaPris) {
        return ["statut" => "erreur", "message" => "Cet email possède déjà un compte."];
    }







// enregistrement du nouvel utilisateur
    $mdpHache = password_hash($mdp, PASSWORD_DEFAULT);
    $insert = $bdd->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, date_naissance) VALUES (?, ?, ?, ?, ?)");
    $insert->execute([$nom, $prenom, $email, $mdpHache, $naissance]);


    //marche pas //
    return ["statut" => "ok", "message" => "Inscription réussie."];
}

?>