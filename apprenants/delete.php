<?php

session_start();
if(!isset($_SESSION['formateur_id'])){
    header('Location: /login/login.php');
    exit;
}
require __DIR__ .'/../config/database.php';



if(isset($_POST['delete'])){

$id = $_POST['id'];


$sql = 'DELETE FROM apprenants 
WHERE id = ?';

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);


header('Location: index.php');
exit;




}

