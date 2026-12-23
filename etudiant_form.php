<?php
require 'config.php';

$id = $_GET['id'] ?? null;
$donnees = ['matricule' => '', 'nom' => '', 'prenom' => '', 'date_naissance' => '', 'email' => '', 'filiere_id' => '', 'niveau_id' => ''];
$erreur = '';

// En modification : charger l'enregistrement existant
if ($id) {
    $req = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
    $req->execute([$id]);
    $donnees = $req->fetch();
    if (!$donnees) {
        rediriger('etudiants.php', 'Enregistrement introuvable.', 'erreur');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['matricule', 'nom', 'prenom', 'date_naissance', 'email', 'filiere_id', 'niveau_id'] as $champ) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }
    $valeurs = [$donnees['matricule'], $donnees['nom'], $donnees['prenom'], $donnees['date_naissance'], $donnees['email'], $donnees['filiere_id'], $donnees['niveau_id']];

    if (in_array('', $valeurs, true)) {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } else {
        try {
            if ($id) {
                // MODIFIER
                $req = $pdo->prepare('UPDATE etudiants SET matricule = ?, nom = ?, prenom = ?, date_naissance = ?, email = ?, filiere_id = ?, niveau_id = ? WHERE id = ?');
                $valeurs[] = $id;
            } else {
                // AJOUTER
                $req = $pdo->prepare('INSERT INTO etudiants (matricule, nom, prenom, date_naissance, email, filiere_id, niveau_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
            }
            $req->execute($valeurs);
            rediriger('etudiants.php', 'Enregistrement réussi.');
        } catch (PDOException $ex) {
            $erreur = $ex->getCode() === '23000'
                ? 'Cette valeur unique existe déjà (matricule, email ou code).'
                : "Erreur lors de l'enregistrement. Vérifiez les valeurs saisies.";
        }
    }
}

$filieres = $pdo->query('SELECT * FROM filieres ORDER BY nom')->fetchAll();
$niveaux = $pdo->query('SELECT * FROM niveaux ORDER BY code')->fetchAll();

$titre = ($id ? 'Modifier' : 'Ajouter') . ' un étudiant';
require 'includes/header.php';
?>
<?php if ($erreur): ?><p class="message erreur"><?= e($erreur) ?></p><?php endif; ?>

<form method="post" class="formulaire">
    <label for="matricule">Matricule</label>
    <input type="text" id="matricule" name="matricule" maxlength="20" value="<?= e($donnees['matricule']) ?>" required>
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" maxlength="50" value="<?= e($donnees['nom']) ?>" required>
    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom" maxlength="80" value="<?= e($donnees['prenom']) ?>" required>
    <label for="date_naissance">Date de naissance</label>
    <input type="date" id="date_naissance" name="date_naissance" value="<?= e($donnees['date_naissance']) ?>" required>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="100" value="<?= e($donnees['email']) ?>" required>
    <label for="filiere_id">Filière</label>
    <select id="filiere_id" name="filiere_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($filieres as $o): ?>
            <option value="<?= $o['id'] ?>" <?= $o['id'] == $donnees['filiere_id'] ? 'selected' : '' ?>><?= e($o['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <label for="niveau_id">Niveau</label>
    <select id="niveau_id" name="niveau_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($niveaux as $o): ?>
            <option value="<?= $o['id'] ?>" <?= $o['id'] == $donnees['niveau_id'] ? 'selected' : '' ?>><?= e($o['code']) ?></option>
        <?php endforeach; ?>
    </select>

    <button class="bouton">Enregistrer</button>
    <a href="etudiants.php">Annuler</a>
</form>
<?php require 'includes/footer.php'; ?>
