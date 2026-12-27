<?php
session_start();
require "config";

// 1. Vérifier si l'ID existe dans l'URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = $_GET['id'];
    // 2. Récupérer les informations du cours
    $req = $pdo->prepare(
        "SELECT * FROM courses WHERE id = :id AND etat = 'publie'");

    $req->execute(['id' => $id]);

    $cours = $req->fetch(PDO::FETCH_ASSOC);

    // 3. Récupérer les leçons du cours
    if ($cours) {
        $req = $pdo->prepare("SELECT * FROM lessons 
        WHERE course_id = :id ORDER BY position ASC");
        $req->execute(['id' => $id]);
        $lessons = $req->fetchAll(PDO::FETCH_ASSOC);
    }

} else {
    $cours = false;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Détails du cours - SkillNest</title>

    <link rel="stylesheet" href="style/details.css">
</head>

<body>

    <!-- Navbar -->
    <header>
        <div class="logo">SkillNest</div>

        <nav>
            <a href="index.php">Accueil</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Bonjour <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
                <a href="me_cours.php">Me Cours</a>
                <a href="deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <a href="#courses">Cours</a>
                <a href="inscription.php">Inscription</a>
                <a href="connexion.php">Connexion</a>
            <?php endif; ?>
        </nav>
    </header>


    <!-- Détails du cours -->
    <section class="course-details">

        <?php if ($cours): ?>
            <h1>
                <?= htmlspecialchars($cours['titre']) ?>
            </h1>
            <p>
                <?= htmlspecialchars($cours['description_courte']) ?>
            </p>
            <p>
                Formateur :
                <?= htmlspecialchars($cours['formateur']) ?>
            </p>
            <p>
                Niveau :
                <?= htmlspecialchars($cours['niveau']) ?>
            </p>
            <p>
                Langue :
                <?= htmlspecialchars($cours['langue']) ?>
            </p>
            <p>
                Durée :
                <?= htmlspecialchars($cours['heures']) ?> heures
            </p>
            <p>
                Prix :
                <?php if ($cours['prix'] > 0): ?>
                    <?= htmlspecialchars($cours['prix']) ?> DH
                <?php else: ?>
                    Gratuit
                <?php endif; ?>
            </p>
            <!-- Programme des leçons -->
            <h2>Programme du cours</h2>
            <?php if (!empty($lessons)): ?>
                <?php foreach ($lessons as $lesson): ?>
                    <div class="lesson">
                        <h3>
                            <?= htmlspecialchars($lesson['titre']) ?>
                        </h3>
                        <p>
                            Leçon <?= htmlspecialchars($lesson['position']) ?>
                        </p>
                        <p>
                            Durée :
                            <?= htmlspecialchars($lesson['duration_minutes']) ?>
                            minutes
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucune leçon disponible pour ce cours.</p>
            <?php endif; ?>
        <?php else: ?>
            <h2>Cours introuvable</h2>
            <p>Ce cours n'existe pas ou n'est pas publié.</p>
        <?php endif; ?>
        <a href="index.php" class="btn">
            Retour au cours
        </a>
    </section>
    <!-- Footer -->
    <footer>
        <p>© 2026 SkillNest - Tous droits réservés</p>
    </footer>

</body>
</html>
