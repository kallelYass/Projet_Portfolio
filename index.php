<?php
require_once "config/settings.php";
require_once "config/connexion.php";
require_once "includes/fonctions.php";

// Les 3 derniers projets
$stmt = $pdo->query("SELECT * FROM projets ORDER BY date_realisation DESC LIMIT 3");
$projets = $stmt->fetchAll();

$titre = "Accueil";
require "includes/header.php";
require "includes/menu.php";
?>

<section class="presentation">
    <div>
        <h1>Bonjour, je suis Ahmed Yassine Kallel</h1>
        <p class="filiere">Ingénierie Informatique, PREPA2</p>
        <p>Étudiant en deuxième année, j'apprends le développement web : HTML et CSS pour les pages, PHP pour les rendre dynamiques, MySQL pour stocker les données. Ce portfolio présente mon parcours et les projets que j'ai réalisés.</p>
        <p><a class="bouton" href="<?= LIEN_GITHUB ?>">Voir mon GitHub</a></p>
        <p>E-mail : <a href="mailto:ahmedyassine.kallel@sesame.com.tn">ahmedyassine.kallel@sesame.com.tn</a></p>
    </div>
    <img class="photo" src="images/photo.jpg" alt="Photo de Ahmed Yassine Kallel">
</section>

<section>
    <h2>Mes derniers projets</h2>
    <?php if (empty($projets)): ?>
        <p>Aucun projet pour le moment.</p>
    <?php endif; ?>
    <div class="grille">
        <?php foreach ($projets as $projet): ?>
            <article class="carte">
                <h3><?= e($projet["titre"]) ?></h3>
                <p><?= e($projet["description"]) ?></p>
                <a href="<?= e($projet["lien_github"]) ?>">Voir le dépôt GitHub</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Découvrir le site</h2>
    <p class="liens">
        <a href="parcours.php">Mon parcours</a>
        <a href="projets.php">Tous mes projets</a>
        <a href="contact.php">Me contacter</a>
    </p>
</section>

<?php require "includes/footer.php"; ?>
