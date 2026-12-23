<?php
require 'config.php';

// SUPPRIMER
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $req = $pdo->prepare('DELETE FROM niveaux WHERE id = ?');
        $req->execute([$_POST['id']]);
        rediriger('niveaux.php', 'Suppression effectuée.');
    } catch (PDOException $ex) {
        rediriger('niveaux.php', 'Suppression impossible : des étudiants sont inscrits dans ce niveau.', 'erreur');
    }
}

// AFFICHER
$lignes = $pdo->query('SELECT * FROM niveaux ORDER BY code')->fetchAll();

$titre = 'Liste des niveaux';
require 'includes/header.php';
?>
<p><a class="bouton" href="niveau_form.php">+ Ajouter un niveau</a></p>

<div class="tableau">
<table>
    <tr><th>Code</th><th>Libellé</th><th>Actions</th></tr>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= e($l['code']) ?></td>
            <td><?= e($l['libelle']) ?></td>
            <td class="actions">
                <a class="bouton modifier" href="niveau_form.php?id=<?= $l['id'] ?>">Modifier</a>
                <form method="post" onsubmit="return confirm('Confirmer la suppression ?');">
                    <input type="hidden" name="id" value="<?= $l['id'] ?>">
                    <button class="bouton supprimer">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$lignes): ?>
        <tr><td colspan="3">Aucun enregistrement.</td></tr>
    <?php endif; ?>
</table>
</div>
<?php require 'includes/footer.php'; ?>
