<?php
require 'config.php';

$id = $_GET['id'] ?? null;
$donnees = ['code' => '', 'nom' => ''];
$erreur = '';

// En modification : charger l'enregistrement existant
if ($id) {
    $req = $pdo->prepare('SELECT * FROM filieres WHERE id = ?');
    $req->execute([$id]);
    $donnees = $req->fetch();
    if (!$donnees) {
        rediriger('filieres.php', 'Enregistrement introuvable.', 'erreur');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['code', 'nom'] as $champ) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }
    $valeurs = [$donnees['code'], $donnees['nom']];

    if (in_array('', $valeurs, true)) {
        $erreur = 'Tous les champs sont obligatoires.';
    } else {
        try {
            if ($id) {
                // MODIFIER
                $req = $pdo->prepare('UPDATE filieres SET code = ?, nom = ? WHERE id = ?');
                $valeurs[] = $id;
            } else {
                // AJOUTER
                $req = $pdo->prepare('INSERT INTO filieres (code, nom) VALUES (?, ?)');
            }
            $req->execute($valeurs);
            rediriger('filieres.php', 'Enregistrement réussi.');
        } catch (PDOException $ex) {
            $erreur = $ex->getCode() === '23000'
                ? 'Cette valeur unique existe déjà (matricule, email ou code).'
                : "Erreur lors de l'enregistrement. Vérifiez les valeurs saisies.";
        }
    }
}

$titre = ($id ? 'Modifier' : 'Ajouter') . ' une filière';
require 'includes/header.php';
?>
<?php if ($erreur): ?><p class="message erreur"><?= e($erreur) ?></p><?php endif; ?>

<form method="post" class="formulaire">
    <label for="code">Code</label>
    <input type="text" id="code" name="code" maxlength="10" value="<?= e($donnees['code']) ?>" required>
    <label for="nom">Nom de la filière</label>
    <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($donnees['nom']) ?>" required>

    <button class="bouton">Enregistrer</button>
    <a href="filieres.php">Annuler</a>
</form>
<?php require 'includes/footer.php'; ?>
