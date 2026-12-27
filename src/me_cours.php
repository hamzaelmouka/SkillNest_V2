<?php 
session_start();
require "config";

$req = $pdo->prepare(
        " SELECT c.titre, c.formateur, e.progression FROM courses c inner join enrollments e ON e.course_id=c.id inner join users u ON u.id =e.user_id where u.id=:use_id "
    );
$req->execute([
        'use_id' => $_SESSION['user_id'],
    ]);
$cours = $req->fetchAll();


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes cours - SkillNest</title>
    <link rel="stylesheet" href="style/me_cours.css">
</head>
<body>
    <header>
        <div class="logo">SkillNest</div>
        <nav>

            <a href="index.php">Accueil</a>
            <span>Bonjour <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
            <a href="me_cours.php" class="active">Mes cours</a>
            <a href="deconnexion.php">Déconnexion</a>
        </nav>
    </header>

    <section class="courses">
        <h2>Mes cours</h2>
        <div class="course-container">
            <?php foreach ($cours as $cour){?>
            <div class="card">
                <div class="card-image">📘</div>
                <div class="card-content">
                    <h3><?php echo $cour['titre'] ?></h3>
                    <p>Formateur : <?php echo $cour['formateur'] ?> </p>
                    <p>Progression : <?php echo $cour['progression'] ?> % </p>
                    <progress value="<?php echo $cour['progression'] ?>" max="100"></progress>
                    <a href="details.php?id=1" class="btn">Voir le cours</a>
                </div>
            </div>
            <?php }?>
        </div>
    </section>
</body>
</html>