<?php
session_start();
require "config";
$req = $pdo->query("SELECT * FROM categories");
$categories = $req->fetchAll(PDO::FETCH_ASSOC);
if(isset($_GET['id']) && $_GET['id'] != ''){
    $req = $pdo->prepare(
        "INSERT INTO enrollments (user_id, course_id, progression) VALUES (:use_id, :cour_id,0) "
    );
    $req->execute([
        'use_id' => $_SESSION['user_id'],
        'cour_id' =>$_GET['id']
    ]);
}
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
            <a href="index.php" class="active">Accueil</a>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role']=='admin'){ ?>
                <span>Bonjour  <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
                <a href="admin.php">Nouveau cours</a>
                <a href="deconnexion.php">Déconnexion</a>
            <?php } elseif(isset($_SESSION['user_id'])){ ?>
                <span>Bonjour <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
                <a href="me_cours.php">Me Cours</a>
                <a href="deconnexion.php">Déconnexion</a>
            <?php }else{ ?>
                <a href="#courses">Cours</a>
                <a href="inscription.php">Inscription</a>
                <a href="connexion.php">Connexion</a>
            <?php }; ?>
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
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['role']!="admin"){ 
                        
                        $req=$pdo->query("SELECT id FROM enrollments WHERE user_id = " . $_SESSION['user_id'] . " AND course_id = " . $cour['id']);
                        $dejaInscrit = $req->fetch();
                         if (!$dejaInscrit){
                        ?>
                    <a href="index.php?id=<?= $cour['id'] ?>" class="btnn">
                        M'inscrire a cours
                    </a>
                    <?php }else{?>
                    <a class="btttt">
                        deja inscrit a cour
                    </a>
                    <?php }} ?>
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