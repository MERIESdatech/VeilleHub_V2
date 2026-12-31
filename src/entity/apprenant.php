<?php
declare(strict_types=1);


class Apprenant extends User {

private string $classe;

public function __construct(
    int $id,
    string $nom,
    string $prenom,
    string $email,
    string $classe
){
    parent::__construct($id, $nom, $prenom, $email);

    $this->classe = $classe;

}

public function getClasse():string {
    return $this->classe;
}




}





?>