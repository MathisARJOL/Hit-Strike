<?php
require_once __DIR__ . '/BDD.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Retourne l'id de l'utilisateur connecté, ou null
function utilisateurConnecte() {
    return $_SESSION['connecte'] ?? null;
}

// Exige une connexion, sinon redirige vers la page de connexion
function exigerConnexion() {
    if (!utilisateurConnecte()) {
        header("Location: connexion.php");
        exit();
    }
}

// ---------- Page INSCRIPTION ----------
function inscrireUtilisateur($nom, $prenom, $email, $naissance, $mdp, $mdp2) {
    global $bdd;

    $nom = trim($nom);
    $prenom = trim($prenom);
    $email = trim($email);

    if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ["statut" => "erreur", "message" => "Veuillez remplir tous les champs avec des valeurs valides."];
    }

    // Calcul de l'âge (date invalide => erreur propre au lieu d'une exception)
    try {
        $dateNaissance = new DateTime($naissance);
    } catch (Exception $e) {
        return ["statut" => "erreur", "message" => "Date de naissance invalide."];
    }
    $age = (new DateTime())->diff($dateNaissance)->y;

    if ($age < 18) {
        return ["statut" => "erreur", "message" => "L'accès est réservé aux personnes majeures."];
    }
    if (strlen($mdp) < 8) {
        return ["statut" => "erreur", "message" => "Le mot de passe doit faire au moins 8 caractères."];
    }
    if ($mdp !== $mdp2) {
        return ["statut" => "erreur", "message" => "Les deux mots de passe sont différents."];
    }

    // Email déjà utilisé ?
    $req = $bdd->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);
    if ($req->fetch()) {
        return ["statut" => "erreur", "message" => "Cet email possède déjà un compte."];
    }

    $mdpHache = password_hash($mdp, PASSWORD_DEFAULT);
    $insert = $bdd->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, date_naissance) VALUES (?, ?, ?, ?, ?)");
    $insert->execute([$nom, $prenom, $email, $mdpHache, $dateNaissance->format('Y-m-d')]);

    return ["statut" => "ok", "message" => "Inscription réussie."];
}

// ---------- Page CONNEXION ----------
function connecterUtilisateur($email, $mdp) {
    global $bdd;
    $email = trim($email);

    $req = $bdd->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);
    $u = $req->fetch();

    if ($u && password_verify($mdp, $u['mot_de_passe'])) {
        if (!headers_sent()) {
            session_regenerate_id(true);
        }
        $_SESSION['connecte'] = (int) $u['id'];   // id de l'utilisateur
        $_SESSION['nom']      = $u['nom'];
        $_SESSION['prenom']   = $u['prenom'];
        $_SESSION['email']    = $u['email'];
        return ["statut" => "ok", "message" => "Connexion réussie."];
    }
    return ["statut" => "erreur", "message" => "Email ou mot de passe incorrect."];
}

// ---------- Page RÉSERVATION ----------
function recupererTerrains() {
    global $bdd;
    return $bdd->query("SELECT id, nom, prix FROM terrains ORDER BY id")->fetchAll();
}

function recupererFormules() {
    global $bdd;
    return $bdd->query("SELECT id, nom, prix FROM formules ORDER BY id")->fetchAll();
}

function ajouterReservation($terrain, $formule, $date, $creneau, $supplements = []) {
    global $bdd;
    $userId = utilisateurConnecte();
    if (!$userId) return ["statut" => "erreur", "message" => "Vous devez être connecté."];

    $terrainId = $terrain === "" ? null : (int)$terrain;
    $formuleId = $formule === "" ? null : (int)$formule;

    if (!$terrainId && !$formuleId) {
        return ["statut" => "erreur", "message" => "Choisissez au moins un terrain ou un équipement."];
    }
    if (empty($date) || empty($creneau)) {
        return ["statut" => "erreur", "message" => "La date et le créneau sont obligatoires."];
    }

    // Calcul sécurisé des suppléments
    $tarifsSupplements = [
        'Glock 17 (5 €)' => 5,
        'Shotgun (10 €)' => 10,
        'Grenade (5 €)' => 5,
        'Gilet tactique (5 €)' => 5
    ];
    $supplementsValides = [];
    $prixSupplements = 0;

    if (is_array($supplements)) {
        foreach ($supplements as $supp) {
            if (isset($tarifsSupplements[$supp])) {
                $supplementsValides[] = $supp;
                $prixSupplements += $tarifsSupplements[$supp];
            }
        }
    }
    $texteSupplements = !empty($supplementsValides) ? implode(', ', $supplementsValides) : null;

    // Vérification de disponibilité (gère les conflits journée vs matin/après-midi)
    if (!empty($terrainId)) {
        if ($creneau === 'journee') {
            $sqlVerif = "SELECT id FROM reservations WHERE terrain_id = ? AND date_resa = ?";
            $stmtVerif = $bdd->prepare($sqlVerif);
            $stmtVerif->execute([$terrainId, $date]);
        } else {
            $sqlVerif = "SELECT id FROM reservations WHERE terrain_id = ? AND date_resa = ? AND (creneau = ? OR creneau = 'journee')";
            $stmtVerif = $bdd->prepare($sqlVerif);
            $stmtVerif->execute([$terrainId, $date, $creneau]);
        }

        if ($stmtVerif->fetch()) {
            return ["statut" => "erreur", "message" => "Ce terrain est déjà réservé sur ce créneau (ou sur la journée complète)."];
        }
    }

    $insert = $bdd->prepare("INSERT INTO reservations (utilisateur_id, terrain_id, formule_id, supplements, prix_supplements, date_resa, creneau) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $insert->execute([$userId, $terrainId, $formuleId, $texteSupplements, $prixSupplements, $date, $creneau]);

    return ["statut" => "ok", "message" => "Réservation enregistrée."];
}


function recupererReservationsUtilisateur() {
    global $bdd;
    $userId = utilisateurConnecte();
    if (!$userId) return [];

    $req = $bdd->prepare("
        SELECT r.id, r.date_resa, r.creneau, r.supplements, r.prix_supplements,
               t.nom AS terrain_nom, t.prix AS terrain_prix, 
               f.nom AS formule_nom, f.prix AS formule_prix
        FROM reservations r
        LEFT JOIN terrains t ON r.terrain_id = t.id
        LEFT JOIN formules f ON r.formule_id = f.id
        WHERE r.utilisateur_id = ?
        ORDER BY r.date_resa DESC
    ");
    $req->execute([$userId]);
    return $req->fetchAll();
}


function annulerReservation($id) {
    global $bdd;
    $userId = utilisateurConnecte();
    if (!$userId) return;
    // On ne peut annuler que ses propres réservations
    $req = $bdd->prepare("DELETE FROM reservations WHERE id = ? AND utilisateur_id = ?");
    $req->execute([(int) $id, $userId]);
}

// Libellé lisible d'un créneau
function libelleCreneau($creneau) {
    $libelles = ['matin' => 'Matinée', 'apres-midi' => 'Après-midi', 'journee' => 'Journée complète'];
    return $libelles[$creneau] ?? $creneau;
}

// ---------- Sécurité CSRF ----------
function genererTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifierTokenCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}
