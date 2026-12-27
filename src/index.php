<?php
session_start();
require "config";
$req = $pdo->query("SELECT * FROM categories");
$categories = $req->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['categorie']) && $_GET['categorie'] != '') {

    $req = $pdo->prepare(
        "SELECT * FROM courses
         WHERE etat = 'publie'
         AND categories_id = :categorie"
    );

    $req->execute([
        'categorie' => $_GET['categorie']
    ]);

} else {

    $req = $pdo->prepare(
        "SELECT * FROM courses WHERE etat = 'publie'"
    );

    $req->execute();
}

$cours = $req->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest - Formation en ligne</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>

    <!-- Navbar -->
    <header>
        <div class="logo">SkillNest</div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="#courses">Cours</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Bonjour <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
                <a href="deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <a href="inscription.php">Inscription</a>
                <a href="connexion.php">Connexion</a>
            <?php endif; ?>
        </nav>
    </header>
    <section class="hero">
        <h1>Apprenez de nouvelles compétences</h1>
        <p>
            Découvrez nos formations et développez vos compétences.
        </p>
        <form method="GET">
            <select name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>">
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Filtrer</button>
        </form>
    </section>

    <!-- Courses -->
    <section class="courses" id="courses">

        <h2>Nos formations</h2>

        <div class="course-container">

            <!-- Card 1 -->
            <?php foreach ($cours as $cour){ ?>
            <div class="card">
                <div class="card-image">📚</div>

                <div class="card-content">
                    <h3><?php echo $cour["titre"]; ?></h3>

                    <p>Formateur : <?php echo $cour["formateur"]; ?></p>
                    <p>Niveau : <?php echo $cour["niveau"]; ?></p>
                    <p>Durée : <?php echo $cour["heures"]; ?> heures</p>

                    <div class="price"><?php 
                    if($cour["prix"]>0){
                        echo $cour["prix"]; 
                        echo "  DH";
                    }else{
                       echo "Gratuit";
                    } ?>
                    </div>

                    <a href="details.php?id=<?= $cour['id'] ?>" class="btn">
                        Voir le cours
                    </a>
                    
                    <a href="details.php?id=<?= $cour['id'] ?>" class="btnn">
                        M'inscrire a cours
                    </a>
                </div>
            </div>
            <?php } ?>

        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2026 SkillNest - Tous droits réservés</p>
    </footer>

</body>
</html>