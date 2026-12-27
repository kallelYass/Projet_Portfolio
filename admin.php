<?php
require_once "config/settings.php";
require_once "config/connexion.php";
require_once "includes/fonctions.php";

$erreurs = [];
$id = 0;   // 0 = ajout, sinon id du projet à modifier
$saisie = ["titre" => "", "description" => "", "technologies" => "",
           "type" => "classe", "date_realisation" => "", "lien_github" => ""];

// ---------- Un formulaire a été envoyé (POST) ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = lirePost("action");
    $id = (int) lirePost("id");

    // Delete : supprimer un projet
    if ($action === "supprimer") {
        $stmt = $pdo->prepare("DELETE FROM projets WHERE id = :id");
        $stmt->execute([":id" => $id]);
        header("Location: admin.php?ok=supprime");
        exit;
    }

    // Create ou Update : ajouter ou modifier un projet
    if ($action === "enregistrer") {
        foreach ($saisie as $champ => $valeur) {
            $saisie[$champ] = lirePost($champ);
        }
        $erreurs = validerProjet($saisie);

        if (empty($erreurs)) {
            $valeurs = [
                ":titre" => $saisie["titre"],
                ":description" => $saisie["description"],
                ":technologies" => $saisie["technologies"],
                ":type" => $saisie["type"],
                ":date_realisation" => $saisie["date_realisation"],
                ":lien_github" => $saisie["lien_github"],
            ];
            if ($id === 0) {
                $stmt = $pdo->prepare("INSERT INTO projets (titre, description, technologies, type, date_realisation, lien_github)
                                       VALUES (:titre, :description, :technologies, :type, :date_realisation, :lien_github)");
                $resultat = "ajoute";
            } else {
                $stmt = $pdo->prepare("UPDATE projets SET titre = :titre, description = :description,
                                       technologies = :technologies, type = :type,
                                       date_realisation = :date_realisation, lien_github = :lien_github
                                       WHERE id = :id");
                $valeurs[":id"] = $id;
                $resultat = "modifie";
            }
            $stmt->execute($valeurs);
            // Redirection : actualiser la page ne renvoie pas le formulaire
            header("Location: admin.php?ok=" . $resultat);
            exit;
        }
    }
}

// ---------- Un lien a été cliqué (GET) ----------

// Modifier : charger le projet dans le formulaire
if (isset($_GET["modifier"])) {
    $stmt = $pdo->prepare("SELECT * FROM projets WHERE id = :id");
    $stmt->execute([":id" => (int) $_GET["modifier"]]);
    $projet = $stmt->fetch();
    if ($projet) {
        $id = $projet["id"];
        $saisie = $projet;
    }
}

// Supprimer : charger le projet pour demander confirmation
$aSupprimer = false;
if (isset($_GET["supprimer"])) {
    $stmt = $pdo->prepare("SELECT * FROM projets WHERE id = :id");
    $stmt->execute([":id" => (int) $_GET["supprimer"]]);
    $aSupprimer = $stmt->fetch();
}

$confirmation = getMessage($_GET["ok"] ?? "");

// Read : lire tous les projets
$stmt = $pdo->query("SELECT * FROM projets ORDER BY date_realisation DESC");
$projets = $stmt->fetchAll();

$titre = "Administration";
require "includes/header.php";
require "includes/menu.php";
?>

<h1>Administration des projets</h1>

<?php if ($confirmation !== ""): ?>
    <p class="succes"><?= $confirmation ?></p>
<?php endif; ?>
<?php foreach ($erreurs as $erreur): ?>
    <p class="erreur"><?= $erreur ?></p>
<?php endforeach; ?>

<?php if ($aSupprimer): ?>
    <form action="admin.php" method="post" class="alerte">
        <p>Voulez-vous vraiment supprimer « <?= e($aSupprimer["titre"]) ?> » ?</p>
        <input type="hidden" name="action" value="supprimer">
        <input type="hidden" name="id" value="<?= $aSupprimer["id"] ?>">
        <button class="bouton" type="submit">Oui, supprimer</button>
        <a href="admin.php">Annuler</a>
    </form>
<?php endif; ?>

<h2><?= $id === 0 ? "Ajouter un projet" : "Modifier le projet" ?></h2>
<form action="admin.php" method="post" novalidate>
    <input type="hidden" name="action" value="enregistrer">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="<?= e($saisie["titre"]) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e($saisie["description"]) ?></textarea>

    <label for="technologies">Technologies</label>
    <input type="text" id="technologies" name="technologies" value="<?= e($saisie["technologies"]) ?>">

    <label for="type">Type</label>
    <select id="type" name="type">
        <option value="classe">Projet de classe</option>
        <option value="individuel" <?= $saisie["type"] === "individuel" ? "selected" : "" ?>>Projet individuel</option>
    </select>

    <label for="date_realisation">Date de réalisation</label>
    <input type="date" id="date_realisation" name="date_realisation" value="<?= e($saisie["date_realisation"]) ?>">

    <label for="lien_github">Lien GitHub</label>
    <input type="url" id="lien_github" name="lien_github" value="<?= e($saisie["lien_github"]) ?>">

    <button class="bouton" type="submit">Enregistrer</button>
</form>

<h2>Liste des projets</h2>
<table>
    <tr><th>Titre</th><th>Date</th><th>Actions</th></tr>
    <?php foreach ($projets as $projet): ?>
        <tr>
            <td><?= e($projet["titre"]) ?></td>
            <td><?= formaterDate($projet["date_realisation"]) ?></td>
            <td>
                <a href="admin.php?modifier=<?= $projet["id"] ?>">Modifier</a>
                <a href="admin.php?supprimer=<?= $projet["id"] ?>">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require "includes/footer.php"; ?>
