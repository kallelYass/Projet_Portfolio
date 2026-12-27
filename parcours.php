<?php
require_once "config/settings.php";
require_once "config/connexion.php";
require_once "includes/fonctions.php";

$parcours = $pdo->query("SELECT * FROM parcours ORDER BY annee_debut DESC")->fetchAll();
$stages = $pdo->query("SELECT * FROM stages ORDER BY date_debut DESC")->fetchAll();
$certifications = $pdo->query("SELECT * FROM certifications ORDER BY date_obtention DESC")->fetchAll();

$titre = "Parcours";
require "includes/header.php";
require "includes/menu.php";
?>

<h1>Mon parcours</h1>

<section>
    <h2>Parcours universitaire</h2>
    <?php if (empty($parcours)): ?>
        <p>Aucune formation pour le moment.</p>
    <?php endif; ?>
    <?php foreach ($parcours as $p): ?>
        <article class="etape">
            <h3><?= e($p["formation"]) ?></h3>
            <p><?= e($p["etablissement"]) ?>, <?= $p["annee_debut"] ?> - <?= $p["annee_fin"] ?? "en cours" ?></p>
            <p><?= e($p["description"] ?? "") ?></p>
        </article>
    <?php endforeach; ?>
</section>

<section>
    <h2>Stages</h2>
    <?php if (empty($stages)): ?>
        <p>Aucun stage effectué pour le moment.</p>
    <?php endif; ?>
    <?php foreach ($stages as $s): ?>
        <article class="etape">
            <h3><?= e($s["sujet"]) ?></h3>
            <p><?= e($s["entreprise"]) ?>, du <?= formaterDate($s["date_debut"]) ?> au <?= formaterDate($s["date_fin"]) ?></p>
            <p><?= e($s["description"] ?? "") ?></p>
        </article>
    <?php endforeach; ?>
</section>

<section>
    <h2>Certifications</h2>
    <?php if (empty($certifications)): ?>
        <p>Aucune certification obtenue pour le moment.</p>
    <?php endif; ?>
    <?php foreach ($certifications as $c): ?>
        <article class="etape">
            <h3><?= e($c["titre"]) ?></h3>
            <p><?= e($c["organisme"]) ?>, <?= formaterDate($c["date_obtention"]) ?></p>
            <?php if (!empty($c["lien"])): ?>
                <a href="<?= e($c["lien"]) ?>">Voir la certification</a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>

<?php require "includes/footer.php"; ?>
