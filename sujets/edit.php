<?php
session_start();

if(!isset($_SESSION['formateur_id'])){
    header('Location: /login/login.php');
    exit;
}

require __DIR__ .'/../config/database.php';

$erreurs = [];

$id = $_GET['id'];

$sql = 'SELECT * from sujets WHERE id = ?';

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$sujet = $stmt->fetch();

$titre =$sujet['titre'];
$categorie = $sujet['categorie'];

if(isset($_POST['modifier'])){
    $titre = $_POST['titre'];
    $categorie = $_POST['categorie'];
    $difficulte = $_POST['difficulte'];
    $formateur_id = $_POST['formateur_id'];
    $description = $_POST['description'];


    if(empty($titre)){
        $erreurs[]= 'titre cant be empty';
    }
    
    if(empty($erreurs)){
    $sql = 'UPDATE sujets 
    SET titre = ?, categorie = ?, difficulte = ?,
    formateur_id = ?, description = ?
    WHERE id = ?';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $titre,
        $categorie,
        $difficulte,
        $formateur_id,
        $description,
        $id
    ]);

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
    <title>Modifier un sujet · VeilleHub</title>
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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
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
        <input type="hidden" name="id" value="1">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?=htmlspecialchars($titre)?>">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="front">Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd">Base de données</option>
                    <option value="outils" selected>Outils</option>
                    <option value="soft_skills">Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" selected>1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="1" selected>Karim Alaoui</option>
                <option value="2">Nadia Chraibi</option>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description">Image, conteneur, docker run, docker ps, docker exec.</textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
