<?php
// Protège un texte avant de l'afficher (contre les attaques XSS)
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? "");
}

// Lit un champ du formulaire et enlève les espaces autour
function lirePost(string $champ): string
{
    return trim($_POST[$champ] ?? "");
}

// "2026-11-16" devient "16/11/2026"
function formaterDate(string $date): string
{
    return date("d/m/Y", strtotime($date));
}

// Texte affiché pour un type de projet
function getLibelleType(string $type): string
{
    return $type === "classe" ? "Projet de classe" : "Projet individuel";
}

// Les 3 derniers projets
function getDerniersProjets(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM projets ORDER BY date_realisation DESC LIMIT 3");
    return $stmt->fetchAll();
}

// Tous les projets
function getProjets(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM projets ORDER BY date_realisation DESC");
    return $stmt->fetchAll();
}

// Les projets d'un seul type
function getProjetsParType(PDO $pdo, string $type): array
{
    $stmt = $pdo->prepare("SELECT * FROM projets WHERE type = :type ORDER BY date_realisation DESC");
    $stmt->execute([":type" => $type]);
    return $stmt->fetchAll();
}

// Vérifie le formulaire de contact et renvoie les erreurs
function validerContact(array $saisie): array
{
    $erreurs = [];
    if (empty($saisie["nom"])) {
        $erreurs["nom"] = "Le nom est obligatoire.";
    }
    if (empty($saisie["email"])) {
        $erreurs["email"] = "L'e-mail est obligatoire.";
    } elseif (!filter_var($saisie["email"], FILTER_VALIDATE_EMAIL)) {
        $erreurs["email"] = "L'e-mail n'est pas valide.";
    }
    if (empty($saisie["sujet"])) {
        $erreurs["sujet"] = "Le sujet est obligatoire.";
    }
    if (empty($saisie["message"])) {
        $erreurs["message"] = "Le message est obligatoire.";
    }
    return $erreurs;
}

// Vérifie le formulaire d'un projet (admin) et renvoie les erreurs
function validerProjet(array $saisie): array
{
    $erreurs = [];
    foreach ($saisie as $champ => $valeur) {
        if (empty($valeur)) {
            $erreurs["vide"] = "Tous les champs sont obligatoires.";
        }
    }
    if (!empty($saisie["lien_github"]) && !filter_var($saisie["lien_github"], FILTER_VALIDATE_URL)) {
        $erreurs["lien_github"] = "Le lien GitHub n'est pas valide.";
    }
    return $erreurs;
}
