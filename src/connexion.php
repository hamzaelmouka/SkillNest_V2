<?php
// Démarrer la session pour mémoriser l'utilisateur
session_start();
require 'config';

$erreur = '';

// Le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    // Chercher l'utilisateur par son email
    $requete = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $requete->execute(['email' => $email]);
    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);
    // Vérifier le mot de passe
    if ($utilisateur && password_verify($motDePasse, $utilisateur['password_hash'])) {
        $_SESSION['user_id'] = $utilisateur['id'];
        $_SESSION['role'] = $utilisateur['role'];
        $_SESSION['nom'] = $utilisateur['nom'];
        header('Location: index.php');
        exit;
    }

    $erreur = "Email ou mot de passe incorrect.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SkillNest</title>
    <link rel="stylesheet" href="style/stylein.css">
</head>
<body>
    <header>
        <div class="logo">SkillNest</div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="index.php#courses">Cours</a>
            <a href="inscription.php">Inscription</a>
            <a href="connexion.php" class="active">Connexion</a>
        </nav>
    </header>
    <section class="auth">
        <div class="auth-card">
            <h1>Connexion</h1>

            <?php if ($erreur): ?>
                <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="email" placeholder="Adresse email" required>
                <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
                <button type="submit" class="btn">Se connecter</button>
            </form>

            <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
        </div>
    </section>
</body>
</html>