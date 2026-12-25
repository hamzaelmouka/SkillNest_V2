<?php
require "config";
$req=$pdo->query("SELECT * FROM courses");
$cours=$req->fetchAll();
// foreach($cours as $user){
//     echo $user["titre"];
// }
// $_GET['search'];
// echo "GET: ";
// print_r($_GET);
// if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["serch"])){
//     $req=$pdo->query("SELECT * FROM courses WHERE titre= $_GET["serch"] ");
//     $cours=$req->fetchAll();
// }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest - Formation en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Navbar -->
    <header>
        <div class="logo">SkillNest</div>

        <nav>
            <a href="#">Accueil</a>
            <a href="#courses">Cours</a>
            <a href="#">Connexion</a>
        </nav>
    </header>

    <!-- Hero -->
    <section class="hero">
        <h1>Apprenez de nouvelles compétences</h1>

        <p>
            Découvrez nos formations et développez vos compétences.
        </p>
    <form method="GET">
        <input
            type="text"
            name="serch"
            class="search"
            placeholder="Rechercher un cours..."
        >
        <button type="submit">Rechercher</button>
    </form>
    </section>

    <!-- Courses -->
    <section class="courses" id="courses">

        <h2>Nos formations</h2>

        <div class="course-container">

            <!-- Card 1 -->
            <?php foreach ($cours as $cour){ ?>
            <div class="card">
                <div class="card-image">💻</div>

                <div class="card-content">
                    <h3><?php echo $cour["titre"]; ?></h3>

                    <p>Formateur : <?php echo $cour["formateur"]; ?></p>
                    <p>Niveau : <?php echo $cour["niveau"]; ?></p>
                    <p>Durée : <?php echo $cour["heures"]; ?> heures</p>

                    <div class="price"><?php 
                    if($cour["prix"]>0){
                        echo $cour["prix"]; 
                        echo "DH";
                    }else{
                       echo "Gratuit";
                    } ?>
                    </div>

                    <a href="#" class="btn">Voir le cours</a>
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