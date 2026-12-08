<?php 
require_once 'fonction.php';


if (!utilisateurConnecte()) {
    header("Location: connexion.php");
    exit();
}


$id_utilisateur = $_SESSION['connecte'];

$req = $bdd->prepare("
    SELECT r.date_resa, r.creneau, t.nom AS terrain_nom, f.nom AS formule_nom 
    FROM reservations r
    LEFT JOIN terrains t ON r.terrain_id = t.id
    LEFT JOIN formules f ON r.formule_id = f.id
    WHERE r.utilisateur_id = ?
    ORDER BY r.date_resa DESC
");
$req->execute([$id_utilisateur]);
$mes_reservations = $req->fetchAll();
?>

<?php $titre = 'Mon compte'; include 'includes/header.php'; ?>
<main>
    <section class="box2">
        <h1>Mon Espace Personnel</h1>
    </section>

    <section class="box">
        <h2>Mes Informations</h2>
        <p><strong>Nom :</strong> <?php echo htmlspecialchars($_SESSION['nom']); ?></p>
        <p><strong>Prénom :</strong> <?php echo htmlspecialchars($_SESSION['prenom']); ?></p>
        <p><strong>Email :</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
    </section>

    <section class="box">
        <h2>Mon Historique de Réservations</h2>
        <?php if (empty($mes_reservations)): ?>
            <p>Vous n'avez pas encore effectué de réservation.</p>
            <a class="bouton" href="reservation.php">Réserver un créneau</a>
        <?php else: ?>
            <table>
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
                    <?php foreach ($mes_reservations as $resa): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($resa['date_resa']))); ?></td>
                            <td><?php echo htmlspecialchars(libelleCreneau($resa['creneau'])); ?></td>
                            <td><?php echo htmlspecialchars($resa['terrain_nom'] ?? 'Aucun'); ?></td>
<td>
    <?php echo htmlspecialchars($resa['formule_nom'] ?? 'Aucun'); ?>
    <?php if (!empty($resa['supplements'])): ?>
        <br><small style="color: #aaa;">+ <?php echo htmlspecialchars($resa['supplements']); ?></small>
    <?php endif; ?>
</td>
<td><?php echo (float)($resa['terrain_prix'] ?? 0) + (float)($resa['formule_prix'] ?? 0) + (float)($resa['prix_supplements'] ?? 0); ?> €</td>
<td>
    <a href="reservation.php" class="bouton bouton-sec">Gérer</a>
</td>
</tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
