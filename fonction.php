<?php
require_once 'connexion_bdd.php';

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

    // Calcul de l'âge
    $dateNaissance = new DateTime($naissance);
    $aujourdhui = new DateTime();
    $age = $aujourdhui->diff($dateNaissance)->y;

    // SQL : Vérifier si l'email existe déjà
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

    // SQL : Insertion du nouvel utilisateur
    $mdpHache = password_hash($mdp, PASSWORD_DEFAULT);
    $insert = $bdd->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, date_naissance) VALUES (?, ?, ?, ?, ?)");
    $insert->execute([$nom, $prenom, $email, $mdpHache, $naissance]);

    return ["statut" => "ok", "message" => "Inscription réussie."];
}

// ---------- Page CONNEXION ----------
function connecterUtilisateur($email, $mdp) {
    global $bdd;
    $email = trim($email);

    // SQL : Récupérer l'utilisateur par son email
    $req = $bdd->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);
    $u = $req->fetch(PDO::FETCH_ASSOC);

    // Vérification du mot de passe haché
    if ($u && password_verify($mdp, $u['mot_de_passe'])) {
        $_SESSION['connecte'] = [
            "id" => $u['id'],
            "prenom" => $u['prenom']
        ];
        return true;
    }
    return false;
}

// ---------- Page RÉSERVATION ----------
function ajouterReservation($terrain, $formule, $date, $creneau) {
    global $bdd;
    $user = utilisateurConnecte();
    
    if (!$user) {
        return ["statut" => "erreur", "message" => "Vous devez être connecté."];
    }
    if (empty($terrain) && empty($formule)) {
        return ["statut" => "erreur", "message" => "Choisissez un terrain et/ou une formule d'équipement."];
    }

    // SQL : Vérifier les doublons de créneau sur le même terrain
    // On sélectionne les réservations pour ce terrain et cette date
    $req = $bdd->prepare("SELECT creneau FROM reservations WHERE terrain_id = ? AND date_resa = ?");
    $req->execute([$terrain, $date]);
    $reservationsExistantes = $req->fetchAll(PDO::FETCH_ASSOC);

    foreach ($reservationsExistantes as $r) {
        $memeCreneau = ($r['creneau'] === $creneau || $r['creneau'] === "Journée complète" || $creneau === "Journée complète");
        if (!empty($terrain) && $memeCreneau) {
            return ["statut" => "erreur", "message" => "Ce terrain est déjà réservé sur ce créneau."];
        }
    }

    // SQL : Insérer la réservation
    // Note : Remplace terrain_id ou formule_id dans la requête selon les noms exacts de tes colonnes
    $insert = $bdd->prepare("INSERT INTO reservations (utilisateur_id, terrain_id, formule_id, date_resa, creneau) VALUES (?, ?, ?, ?, ?)");
    $insert->execute([$user['id'], !empty($terrain) ? $terrain : null, !empty($formule) ? $formule : null, $date, $creneau]);

    return ["statut" => "ok", "message" => "Réservation enregistrée."];
}

function recupererReservationsUtilisateur() {
    global $bdd;
    $user = utilisateurConnecte();
    if (!$user) return [];

    // SQL : Récupère les réservations de l'utilisateur connecté triées par date
    $req = $bdd->prepare("SELECT * FROM reservations WHERE utilisateur_id = ? ORDER BY date_resa DESC");
    $req->execute([$user['id']]);
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

function annulerReservation($id) {
    global $bdd;
    // SQL : Supprime la réservation sélectionnée
    $req = $bdd->prepare("DELETE FROM reservations WHERE id = ?");
    $req->execute([$id]);
}
