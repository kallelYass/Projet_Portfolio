<?php
session_start();
require_once "config/settings.php";
require_once "config/connexion.php";
require_once "config/admin.php";
require_once "includes/fonctions.php";

$action = lirePost("action");
$erreurs = [];
$confirmation = "";
$id = 0;
$saisie = ["titre" => "", "description" => "", "technologies" => "",
           "type" => "classe", "date_realisation" => "", "lien_github" => ""];

// Connexion et déconnexion
if ($action === "connexion") {
    if (MOT_DE_PASSE_ADMIN !== "" && lirePost("mot_de_passe") === MOT_DE_PASSE_ADMIN) {
        $_SESSION["admin"] = true;
    } else {
        $erreurs["connexion"] = "Mot de passe incorrect.";
    }
}
if ($action === "deconnexion") {
    unset($_SESSION["admin"]);
}
$connecte = isset($_SESSION["admin"]);

if ($connecte) {
    // Supprimer un projet
    if ($action === "supprimer") {
        $stmt = $pdo->prepare("DELETE FROM projets WHERE id = :id");
        $stmt->execute([":id" => (int) lirePost("id")]);
        $confirmation = "Projet supprimé.";
    }

    // Ajouter ou modifier un projet
    if ($action === "enregistrer") {
        $id = (int) lirePost("id");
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
                $confirmation = "Projet ajouté.";
            } else {
                $stmt = $pdo->prepare("UPDATE projets SET titre = :titre, description = :description,
                                       technologies = :technologies, type = :type,
                                       date_realisation = :date_realisation, lien_github = :lien_github
                                       WHERE id = :id");
                $valeurs[":id"] = $id;
                $confirmation = "Projet modifié.";
            }
            $stmt->execute($valeurs);
            $id = 0;
            $saisie = ["titre" => "", "description" => "", "technologies" => "",
                       "type" => "classe", "date_realisation" => "", "lien_github" => ""];
        }
    }

    // Charger le projet à modifier dans le formulaire
    if ($action === "modifier") {
        $stmt = $pdo->prepare("SELECT * FROM projets WHERE id = :id");
        $stmt->execute([":id" => (int) lirePost("id")]);
        $projet = $stmt->fetch();
        if ($projet) {
            $id = $projet["id"];
            $saisie = $projet;
        }
    }

    // Lire tous les projets
    $projets = getProjets($pdo);
}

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

<?php if (!$connecte): ?>
    <form action="admin.php" method="post">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe">
        <button class="bouton" type="submit" name="action" value="connexion">Se connecter</button>
    </form>
<?php else: ?>
    <h2><?= $id === 0 ? "Ajouter un projet" : "Modifier le projet" ?></h2>
    <form action="admin.php" method="post" novalidate>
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

        <button class="bouton" type="submit" name="action" value="enregistrer">Enregistrer</button>
    </form>

    <h2>Liste des projets</h2>
    <table>
        <tr><th>Titre</th><th>Date</th><th>Actions</th></tr>
        <?php foreach ($projets as $projet): ?>
            <tr>
                <td><?= e($projet["titre"]) ?></td>
                <td><?= formaterDate($projet["date_realisation"]) ?></td>
                <td>
                    <form action="admin.php" method="post">
                        <input type="hidden" name="id" value="<?= $projet["id"] ?>">
                        <button type="submit" name="action" value="modifier">Modifier</button>
                        <button type="submit" name="action" value="supprimer">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <form action="admin.php" method="post">
        <button class="bouton" type="submit" name="action" value="deconnexion">Se déconnecter</button>
    </form>
<?php endif; ?>

<?php require "includes/footer.php"; ?>
