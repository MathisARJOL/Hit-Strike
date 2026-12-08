<?php $titre = 'Accueil'; include 'includes/header.php'; ?>
<main>
    <section class="box2">
<h1>Hit Strike</h1>
</section>
<section class="box">
    <h2>Présentation</h2>
    <p>Hit Strike est un centre dédié à l'airsoft, spécialisé dans les scénarios de type militaire en terrain CQB : capture de drapeau, affrontements en zone urbaine reconstituée et scénarios tactiques par équipes.</p>
    <p>Le site propose la location du terrain par créneau, la location de répliques et d'équipements de protection. L'accès est réservé aux personnes majeures, à partir de 18 ans.</p>
</section>

<section class="box">
    <h2>Qu'est-ce que l'airsoft et le CQB ?</h2>
    <p>L'airsoft est un loisir de plein air qui se pratique avec des répliques de fusils et de pistolets tirant des billes en plastique biodégradable. Le but du jeu est de toucher les joueurs adverses pour les éliminer, dans le respect de règles de sécurité strictes, notamment le port obligatoire d'une protection faciale.</p>
    <p>Le CQB, pour Close Quarter Battle (combat rapproché), désigne les parties qui se déroulent dans des espaces fermés ou semi-fermés reconstituant un environnement urbain : couloirs, pièces, obstacles et zones de passage étroites. Ce format favorise des affrontements rapides et tactiques, différents des parties en terrain extérieur.</p>
    <img src="images/accueil.jpg" alt="Joueurs en partie CQB vue du dessus">
</section>

<section class="box">
    <h2>Réserver</h2>
    <p>La réservation d'un terrain ou d'un équipement est réservée aux membres connectés.</p>
    <?php if (utilisateurConnecte()): ?>
        <a class="bouton" href="reservation.php">Réserver un créneau</a>
    <?php else: ?>
        <a class="bouton" href="connexion.php">Se connecter</a>
        <a class="bouton bouton-sec" href="inscription.php">Créer un compte</a>
    <?php endif; ?>
</section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
