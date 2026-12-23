<?php
require 'config.php';

$id = $_GET['id'] ?? null;
$donnees = ['code' => '', 'libelle' => ''];
$erreur = '';

// En modification : charger l'enregistrement existant
if ($id) {
    $req = $pdo->prepare('SELECT * FROM niveaux WHERE id = ?');
    $req->execute([$id]);
    $donnees = $req->fetch();
    if (!$donnees) {
        rediriger('niveaux.php', 'Enregistrement introuvable.', 'erreur');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['code', 'libelle'] as $champ) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }
    $valeurs = [$donnees['code'], $donnees['libelle']];

    if (in_array('', $valeurs, true)) {
        $erreur = 'Tous les champs sont obligatoires.';
    } else {
        try {
            if ($id) {
                // MODIFIER
                $req = $pdo->prepare('UPDATE niveaux SET code = ?, libelle = ? WHERE id = ?');
                $valeurs[] = $id;
            } else {
                // AJOUTER
                $req = $pdo->prepare('INSERT INTO niveaux (code, libelle) VALUES (?, ?)');
            }
            $req->execute($valeurs);
            rediriger('niveaux.php', 'Enregistrement réussi.');
        } catch (PDOException $ex) {
            $erreur = $ex->getCode() === '23000'
                ? 'Cette valeur unique existe déjà (matricule, email ou code).'
                : "Erreur lors de l'enregistrement. Vérifiez les valeurs saisies.";
        }
    }
}

$titre = ($id ? 'Modifier' : 'Ajouter') . ' un niveau';
require 'includes/header.php';
?>
<?php if ($erreur): ?><p class="message erreur"><?= e($erreur) ?></p><?php endif; ?>

<form method="post" class="formulaire">
    <label for="code">Code (ex. L1)</label>
    <input type="text" id="code" name="code" maxlength="10" value="<?= e($donnees['code']) ?>" required>
    <label for="libelle">Libellé</label>
    <input type="text" id="libelle" name="libelle" maxlength="50" value="<?= e($donnees['libelle']) ?>" required>

    <button class="bouton">Enregistrer</button>
    <a href="niveaux.php">Annuler</a>
</form>
<?php require 'includes/footer.php'; ?>
