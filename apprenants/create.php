<?php

session_start();
if(!isset($_SESSION['formateur_id'])){
    header('Location: /login/login.php');
    exit;
}

require __DIR__ .'/../config/database.php';


$erreurs = [];

$nom ="";
$prenom = "";
$email = "";


if(isset($_POST['ajouter'])){


$nom = trim($_POST['nom']);
$prenom = trim($_POST['prenom']);
$email = trim($_POST['email']);
$classe = $_POST['classe'];

if(empty($nom)){
    $erreurs[] = 'Nom est obligatiore ! ';
}
if(empty($prenom)){
    $erreurs[] = 'Prenom est obligatoire ! ';
}
if(empty($email)){
    $erreurs[] = "L'adresse email n'est pas valide.";
}

if(empty($erreurs)){


$sql = 'INSERT INTO apprenants (  nom, prenom, email, classe)
values (?,?,?,?)';

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $nom,
    $prenom,
    $email,
    $classe
]);


if($stmt->rowCount()>0){
    header('Location: index.php?error=created');
    exit;
}
header('Location: index.php');
exit;

}
}




?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un apprenant · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(!empty($erreurs)):?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($erreurs as $erreur):?>
        <li><?=htmlspecialchars($erreur)?></li>
        <?php endforeach;?>
    </ul>
</div>
<?php endif;?>
<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="">
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="A1">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit" name="ajouter" value="1">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
