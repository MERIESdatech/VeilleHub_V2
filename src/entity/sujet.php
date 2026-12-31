<?php
declare(strict_types=1);


class Sujet {

    public const CATEGORIES = [
        'front' => 'Frontend',
        'back' => 'Backend',
        'bdd' => 'Base de données',
        'outils' => 'Outils',
        'soft_skills' => 'Soft skills',
    ];

    public const DIFFICULTES = [
        1 => 'Facile',
        2 => 'Moyen',
        3 => 'Difficile',
    ];


    private readonly int $id;
    private string $titre;
    private string $categorie;
    private int $difficulte;
    private ?string $description;
    private DateTimeImmutable $dateCreation;

    public function __construct(
        int $id,
        string $titre,
        string $categorie,
        int $difficulte,
        ?string $description,
        DateTimeImmutable $dateCreation
    ){
        $this->id = $id;
        $this->titre = $titre;
        $this->categorie = $categorie;
        $this->difficulte = $difficulte;
        $this->description = $description;
        $this->dateCreation = $dateCreation;
    }

    public function getId():int {
        return $this->id;
    }

    public function getTitre():string {
        return $this->titre;
    }

    public function getCategorie():string {
        return $this->categorie;
    }

    public function getDifficulte():int {
        return $this->difficulte;
    }

    public function getDescription():?string {
        return $this->description;
    }

    public function getDateCreation():DateTimeImmutable {
        return $this->dateCreation;
    }
    
    public function liblleCategorie():string {
        return self::CATEGORIE[$this->categorie] ?? 'Autre';
    }

    public function liblleDifficulte():string {
        return self::DIFFICULTE[$this->difficulte] ?? 'inconnue';
    }
}