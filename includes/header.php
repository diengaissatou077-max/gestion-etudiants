<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> - Gestion des étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <strong>Gestion des étudiants</strong>
    <a href="index.php">Accueil</a>
    <a href="etudiants.php">Étudiants</a>
    <a href="filieres.php">Filières</a>
    <a href="niveaux.php">Niveaux</a>
</nav>
<main>
    <h1><?= e($titre) ?></h1>
    <?php if (isset($_GET['msg'])): ?>
        <p class="message <?= ($_GET['type'] ?? '') === 'erreur' ? 'erreur' : 'succes' ?>"><?= e($_GET['msg']) ?></p>
    <?php endif; ?>
