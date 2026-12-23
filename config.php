<?php
// Connexion à MySQL (valeurs par défaut de WampServer)
$hote = 'localhost';
$base = 'gestion_etudiants';
$utilisateur = 'root';
$motdepasse = '';

try {
    $pdo = new PDO("mysql:host=$hote;dbname=$base;charset=utf8mb4", $utilisateur, $motdepasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
}

// Protège l'affichage contre l'injection de code HTML
function e($texte) {
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Redirige vers une page avec un message
function rediriger($page, $message, $type = 'succes') {
    header("Location: $page?" . http_build_query(['msg' => $message, 'type' => $type]));
    exit;
}
