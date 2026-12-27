<?php
require_once "config/settings.php";
require_once "config/connexion.php";
require_once "includes/fonctions.php";

$type = $_GET["type"] ?? "";

if ($type === "classe" || $type === "individuel") {
    // Un seul type : la valeur vient de l'URL, donc requête préparée
    $stmt = $pdo->prepare("SELECT * FROM projets WHERE type = :type ORDER BY date_realisation DESC");
    $stmt->execute([":type" => $type]);
} else {
    $stmt = $pdo->query("SELECT * FROM projets ORDER BY date_realisation DESC");
}
$projets = $stmt->fetchAll();

$titre = "Projets";
require "includes/header.php";
require "includes/menu.php";
?>

<h1>Mes projets</h1>

<p class="liens">
    Filtrer :
    <a href="projets.php">Tous</a>
    <a href="projets.php?type=classe">Classe</a>
    <a href="projets.php?type=individuel">Individuel</a>
</p>

<?php if (empty($projets)): ?>
    <p>Aucun projet pour le moment.</p>
<?php endif; ?>

<div class="grille">
    <?php foreach ($projets as $projet): ?>
        <article class="carte">
            <h3><?= e($projet["titre"]) ?></h3>
            <p><?= e($projet["description"]) ?></p>
            <p>Technologies : <?= e($projet["technologies"]) ?></p>
            <p>Type : <?= getLibelleType($projet["type"]) ?></p>
            <p>Date : <?= formaterDate($projet["date_realisation"]) ?></p>
            <a href="<?= e($projet["lien_github"]) ?>">Voir le dépôt GitHub</a>
        </article>
    <?php endforeach; ?>
</div>

<?php require "includes/footer.php"; ?>
