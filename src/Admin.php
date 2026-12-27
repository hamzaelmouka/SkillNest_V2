<?php
session_start();
require "config";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../connexion.php');
    exit;
}

$message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description_courte'] ?? '');
    $formateur = trim($_POST['formateur'] ?? '');

    if ($titre === '' || $description === '' || $formateur === '') {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $date = $_POST['etat'] === 'publie' ? date('Y-m-d') : null;

        $req = $pdo->prepare(
            "INSERT INTO courses
             (titre, description_courte, formateur, categories_id, niveau, langue, heures, prix, etat, date_publication)
             VALUES
             (:titre, :description, :formateur, :categorie, :niveau, :langue, :heures, :prix, :etat, :date_pub)"
        );

        $req->execute([
            'titre' => $titre,
            'description' => $description,
            'formateur' => $formateur,
            'categorie' => $_POST['categories_id'],
            'niveau' => $_POST['niveau'],
            'langue' => $_POST['langue'],
            'heures' => $_POST['heures'],
            'prix' => $_POST['prix'],
            'etat' => $_POST['etat'],
            'date_pub' => $date
        ]);

        $message = "Cours ajouté avec succès.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - SkillNest</title>
    <link rel="stylesheet" href="../style/admin.css">
</head>
<body>
    <header>
        <div class="logo">SkillNest </div>
        <nav>
            <a href="index.php">Accueil</a>
            <span>Bonjour  <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
            <a href="admin.php" class="active">Nouveau cours</a>
            <a href="../deconnexion.php">Déconnexion</a>
        </nav>
    </header>

    <main class="admin-card">
        <h1>Ajouter un cours</h1>

        <form method="POST">
            <label class="full">Titre
                <input type="text" name="titre" maxlength="100" required>
            </label>
            <label class="full">Description courte
                <input type="text" name="description_courte" maxlength="100" required>
            </label>
            <label>Formateur
                <input type="text" name="formateur" maxlength="100" required>
            </label>
            <label>Catégorie
                <select name="categories_id">
                    <option value="1">Programmation</option>
                    <option value="2">Web Design</option>
                    <option value="3">Base de donnees</option>
                    <option value="4">Marketing</option>
                    <option value="5">Cybersecurite</option>
                    <option value="6">Intelligence artificielle</option>
                </select>
            </label>
            <label>Niveau
                <select name="niveau">
                    <option value="debutant">Débutant</option>
                    <option value="intermediaire">Intermédiaire</option>
                    <option value="avance">Avancé</option>
                </select>
            </label>
            <label>Langue
                <select name="langue">
                    <option value="fr">Français</option>
                    <option value="ar">Arabe</option>
                    <option value="en">Anglais</option>
                </select>
            </label>
            <label>Heures
                <input type="number" name="heures" min="0" required>
            </label>
            <label>Prix (DH)
                <input type="number" name="prix" min="0" step="0.01" required>
            </label>
            <label class="full">État
                <select name="etat">
                    <option value="brouillon">Brouillon</option>
                    <option value="publie">Publié</option>
                </select>
            </label>
            <button type="submit" class="full">Ajouter le cours</button>
            <p><?= htmlspecialchars($message) ?></p>
        </form>
    </main>
</body>
</html>