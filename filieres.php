<?php
require 'config.php';

// SUPPRIMER
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $req = $pdo->prepare('DELETE FROM filieres WHERE id = ?');
        $req->execute([$_POST['id']]);
        rediriger('filieres.php', 'Suppression effectuée.');
    } catch (PDOException $ex) {
        rediriger('filieres.php', 'Suppression impossible : des étudiants sont inscrits dans cette filière.', 'erreur');
    }
}

// AFFICHER
$lignes = $pdo->query('SELECT * FROM filieres ORDER BY nom')->fetchAll();

$titre = 'Liste des filières';
require 'includes/header.php';
?>
<p><a class="bouton" href="filiere_form.php">+ Ajouter une filière</a></p>

<div class="tableau">
<table>
    <tr><th>Code</th><th>Nom</th><th>Actions</th></tr>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= e($l['code']) ?></td>
            <td><?= e($l['nom']) ?></td>
            <td class="actions">
                <a class="bouton modifier" href="filiere_form.php?id=<?= $l['id'] ?>">Modifier</a>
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
