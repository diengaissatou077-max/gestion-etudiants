<?php
require 'config.php';

// SUPPRIMER
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $req = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
        $req->execute([$_POST['id']]);
        rediriger('etudiants.php', 'Suppression effectuée.');
    } catch (PDOException $ex) {
        rediriger('etudiants.php', 'Suppression impossible.', 'erreur');
    }
}

// AFFICHER
$lignes = $pdo->query('SELECT e.*, f.nom AS filiere, n.code AS niveau FROM etudiants e JOIN filieres f ON f.id = e.filiere_id JOIN niveaux n ON n.id = e.niveau_id ORDER BY e.nom, e.prenom')->fetchAll();

$titre = 'Liste des étudiants';
require 'includes/header.php';
?>
<p><a class="bouton" href="etudiant_form.php">+ Ajouter un étudiant</a></p>

<div class="tableau">
<table>
    <tr><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Date de naissance</th><th>Email</th><th>Filière</th><th>Niveau</th><th>Actions</th></tr>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= e($l['matricule']) ?></td>
            <td><?= e($l['nom']) ?></td>
            <td><?= e($l['prenom']) ?></td>
            <td><?= e(date('d/m/Y', strtotime($l['date_naissance']))) ?></td>
            <td><?= e($l['email']) ?></td>
            <td><?= e($l['filiere']) ?></td>
            <td><?= e($l['niveau']) ?></td>
            <td class="actions">
                <a class="bouton modifier" href="etudiant_form.php?id=<?= $l['id'] ?>">Modifier</a>
                <form method="post" onsubmit="return confirm('Confirmer la suppression ?');">
                    <input type="hidden" name="id" value="<?= $l['id'] ?>">
                    <button class="bouton supprimer">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$lignes): ?>
        <tr><td colspan="8">Aucun enregistrement.</td></tr>
    <?php endif; ?>
</table>
</div>
<?php require 'includes/footer.php'; ?>
