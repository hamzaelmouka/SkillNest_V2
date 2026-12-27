<?php
require 'config';

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nom === '' || $email === '' || $password === '') {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Email invalide.";
    } else {
        $req = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $req->execute(['email' => $email]);

        if ($req->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            $req = $pdo->prepare(
                "INSERT INTO users (nom, email, password_hash)
                 VALUES (:nom, :email, :hash)"
            );
            $req->execute([
                'nom' => $nom,
                'email' => $email,
                'hash' => password_hash($password, PASSWORD_DEFAULT)
            ]);
            $succes = "Compte créé avec succès.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - SkillNest</title>
    <link rel="stylesheet" href="style/stylein.css">
</head>
<body>
    <header>
        <div class="logo">SkillNest</div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="#courses">Cours</a>
            <a href="inscription.php" class="active">Inscription</a>
            <a href="connexion.php">Connexion</a>
        </nav>
    </header>
    <section class="auth">
        <div class="auth-card">
            <h1>Créer un compte</h1>

            <?php if ($erreur): ?>
                <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <?php if ($succes): ?>
                <p class="succes"><?= htmlspecialchars($succes) ?></p>
            <?php endif; ?>

            <form method="POST" novalidate>
                <input type="text" name="nom" placeholder="Nom">
                <input type="email" name="email" placeholder="Email">
                <input type="password" name="password" placeholder="Mot de passe">
                <button type="submit" class="btn">S'inscrire</button>
            </form>
        </div>
    </section>
</body>
</html>