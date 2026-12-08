<?php
require_once 'fonction.php';
exigerConnexion();

$message = "";
$classeMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifierTokenCSRF($_POST['csrf_token'] ?? '')) {
        $message = "Erreur de sécurité (jeton invalide). Veuillez recharger la page.";
        $classeMessage = "erreur";
    } else {
        if (isset($_POST['annuler'])) {
            annulerReservation($_POST['annuler']);
            $message = "Réservation annulée.";
            $classeMessage = "ok";
        } else {
$resultat = ajouterReservation(
    $_POST['terrain'] ?? '',
    $_POST['formule'] ?? '',
    $_POST['date_resa'] ?? '',
    $_POST['creneau'] ?? '',
    $_POST['supplements'] ?? []
);
            $message = $resultat['message'];
            $classeMessage = $resultat['statut'] === "ok" ? "ok" : "erreur";
        }
    }
}


$terrains = recupererTerrains();
$formules = recupererFormules();
$reservations = recupererReservationsUtilisateur();
?>
<?php $titre = 'Réservations'; include 'includes/header.php'; ?>
<main>
    <section class="box2">
        <h1>Réservations</h1>
    </section>
    <section class="box box-form">
        <h2>Nouvelle réservation</h2>
        <p id="message" class="<?php echo $classeMessage; ?>"><?php echo htmlspecialchars($message); ?></p>
        <form id="form-resa" method="POST" action="reservation.php">
            <input type="hidden" name="csrf_token" value="<?php echo genererTokenCSRF(); ?>">
           <label for="terrain">Terrain</label>
<select id="terrain" name="terrain">
    <option value="" data-prix="0">Aucun (0 €)</option>
    <?php foreach ($terrains as $t): ?>
        <option value="<?php echo (int) $t['id']; ?>" data-prix="<?php echo (float) $t['prix']; ?>">
            <?php echo htmlspecialchars($t['nom']) . ' (' . (float) $t['prix'] . ' €)'; ?>
        </option>
    <?php endforeach; ?>
</select>
<label for="formule">Équipement</label>
<select id="formule" name="formule">
    <option value="" data-prix="0">Aucun (0 €)</option>
    <?php foreach ($formules as $f): ?>
        <option value="<?php echo (int) $f['id']; ?>" data-prix="<?php echo (float) $f['prix']; ?>">
            <?php echo htmlspecialchars($f['nom']) . ' (' . (float) $f['prix'] . ' €)'; ?>
        </option>
    <?php endforeach; ?>
</select>
<label>Suppléments (optionnel)</label>
<div style="text-align: left; max-width: 400px; margin: 5px auto 15px;">
    <label style="display: block; font-weight: normal; cursor: pointer;">
        <input type="checkbox" class="option-supp" name="supplements[]" value="Glock 17 (5 €)" data-prix="5"> Glock 17 (+5 €)
    </label>
    <label style="display: block; font-weight: normal; cursor: pointer;">
        <input type="checkbox" class="option-supp" name="supplements[]" value="Shotgun (10 €)" data-prix="10"> Shotgun (+10 €)
    </label>
    <label style="display: block; font-weight: normal; cursor: pointer;">
        <input type="checkbox" class="option-supp" name="supplements[]" value="Grenade (5 €)" data-prix="5"> Grenade (+5 €)
    </label>
    <label style="display: block; font-weight: normal; cursor: pointer;">
        <input type="checkbox" class="option-supp" name="supplements[]" value="Gilet tactique (5 €)" data-prix="5"> Gilet tactique (+5 €)
    </label>
</div>
            <label for="date_resa">Date</label>
            <div class="conteneur-date">
                <input type="date" onclick="this.showPicker()" id="date_resa" name="date_resa"
                       min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <label for="creneau">Créneau</label>
            <select id="creneau" name="creneau">
                <option value="matin">Matinée</option>
                <option value="apres-midi">Après-midi</option>
                <option value="journee">Journée complète</option>
            </select>

            <p style="margin-top: 15px; font-size: 18px;">
                <strong>Total estimé : <span id="prix-total" style="color: var(--vert);">0</span> €</strong>
            </p>
            <button type="submit" class="bouton">Réserver</button>

        </form>
    </section>

    <section class="box">
        <h2>Mes réservations</h2>
        <?php if (empty($reservations)): ?>
            <p>Vous n'avez pas encore effectué de réservation.</p>
        <?php else: ?>
            <table id="liste-resa">
                <thead>
                <tr>
    <th>Date</th>
    <th>Créneau</th>
    <th>Terrain</th>
    <th>Équipement</th>
    <th>Prix</th>
    <th>Action</th>
</tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $r): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($r['date_resa']))); ?></td>
                            <td><?php echo htmlspecialchars(libelleCreneau($r['creneau'])); ?></td>
                            <td><?php echo htmlspecialchars($r['terrain_nom'] ?? 'Aucun'); ?></td>
<td>
    <?php echo htmlspecialchars($r['formule_nom'] ?? 'Aucun'); ?>
    <?php if (!empty($r['supplements'])): ?>
        <br><small style="color: #aaa;">+ <?php echo htmlspecialchars($r['supplements']); ?></small>
    <?php endif; ?>
</td>
<td><?php echo (float)($r['terrain_prix'] ?? 0) + (float)($r['formule_prix'] ?? 0) + (float)($r['prix_supplements'] ?? 0); ?> €</td>

<td>
    <?php if (strtotime($r['date_resa']) >= strtotime('today')): ?>
        <form method="POST" action="reservation.php" onsubmit="return confirm('Annuler cette réservation ?');">
            <input type="hidden" name="csrf_token" value="<?php echo genererTokenCSRF(); ?>">
            <button type="submit" name="annuler" value="<?php echo (int) $r['id']; ?>" class="bouton bouton-sec">Annuler</button>
        </form>
    <?php else: ?>
        <span>Terminée</span>
    <?php endif; ?>
</td>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>
<script src="JavaScript.js"></script>
<?php include 'includes/footer.php'; ?>
</body>
</html>
