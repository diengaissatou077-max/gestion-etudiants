<?php
require 'config.php';
$titre = 'Accueil';
$cartes = [
    'Étudiants' => ['etudiants.php', $pdo->query('SELECT COUNT(*) FROM etudiants')->fetchColumn()],
    'Filières'  => ['filieres.php',  $pdo->query('SELECT COUNT(*) FROM filieres')->fetchColumn()],
    'Niveaux'   => ['niveaux.php',   $pdo->query('SELECT COUNT(*) FROM niveaux')->fetchColumn()],
];
require 'includes/header.php';
?>
<div class="cartes">
    <?php foreach ($cartes as $nom => [$lien, $total]): ?>
        <a class="carte" href="<?= $lien ?>"><span><?= $total ?></span><?= $nom ?></a>
    <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>
