<?php include 'includes/header.php'; ?>
<main>


    <section class="box2">
<h1>Réservations</h1>
</section>


<section class="box box-form">
    <h2>Nouvelle réservation</h2>
    <p id="message"></p>
    <form id="form-resa">
        <label for="terrain">Terrain</label>
        <select id="terrain">
            <option value="">Aucun</option>
            <option>Petit terrain 1</option><option>Petit terrain 2</option>
            <option>Petit terrain 3</option><option>Petit terrain 4</option>
            <option>Moyen terrain 1</option><option>Moyen terrain 2</option>
            <option>Moyen terrain 3</option><option>Moyen terrain 4</option>
            <option>Grand terrain</option>
        </select>
        <label for="formule">Équipement</label>
        <select id="formule">
            <option value="">Aucun</option>
            <option>Formule Découverte</option>
            <option>Formule Commando</option>
        </select>
        <label for="date_resa">Date</label>
        <div class="conteneur-date">
            <input type="date" onclick="this.showPicker()" id="date_resa" required>
        </div>
        <label for="creneau">Créneau</label>
        <select id="creneau">
            <option>Matinée</option>
            <option>Après-midi</option>
            <option>Journée complète</option>
        </select>
        <button type="submit" class="bouton">Réserver</button>
    </form>
</section>

<section class="box">
    <h2>Mes réservations</h2>
    <table id="liste-resa"></table>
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




