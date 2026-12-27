<?php
require_once "config/settings.php";
require_once "config/connexion.php";
require_once "includes/fonctions.php";

$saisie = ["nom" => "", "email" => "", "sujet" => "", "message" => ""];
$erreurs = [];
$confirmation = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $saisie = [
        "nom" => lirePost("nom"),
        "email" => lirePost("email"),
        "sujet" => lirePost("sujet"),
        "message" => lirePost("message"),
    ];
    $erreurs = validerContact($saisie);

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("INSERT INTO messages (nom, email, sujet, message, date_envoi)
                               VALUES (:nom, :email, :sujet, :message, NOW())");
        $stmt->execute([
            ":nom" => $saisie["nom"],
            ":email" => $saisie["email"],
            ":sujet" => $saisie["sujet"],
            ":message" => $saisie["message"],
        ]);
        $confirmation = "Merci, votre message a bien été envoyé.";
        $saisie = ["nom" => "", "email" => "", "sujet" => "", "message" => ""];
    }
}

$titre = "Contact";
require "includes/header.php";
require "includes/menu.php";
?>

<h1>Contactez-moi</h1>

<?php if ($confirmation !== ""): ?>
    <p class="succes"><?= $confirmation ?></p>
<?php endif; ?>

<form action="contact.php" method="post" novalidate>
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="<?= e($saisie["nom"]) ?>">
    <p class="erreur"><?= $erreurs["nom"] ?? "" ?></p>

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" value="<?= e($saisie["email"]) ?>">
    <p class="erreur"><?= $erreurs["email"] ?? "" ?></p>

    <label for="sujet">Sujet</label>
    <input type="text" id="sujet" name="sujet" value="<?= e($saisie["sujet"]) ?>">
    <p class="erreur"><?= $erreurs["sujet"] ?? "" ?></p>

    <label for="message">Message</label>
    <textarea id="message" name="message" rows="7"><?= e($saisie["message"]) ?></textarea>
    <p class="erreur"><?= $erreurs["message"] ?? "" ?></p>

    <button class="bouton" type="submit">Envoyer</button>
</form>

<?php require "includes/footer.php"; ?>
