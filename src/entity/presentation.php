<?php
declare(strict_types=1);

class Presentation {
 
   private readonly int $id;
   private Apprenant $apprenant;
   private Sujet $sujet;
   private ?float $note;
   private ?string $feedback;
   private DateTimeImmutable $datePresentation;


   public function __construct(
    int $id,
    Apprenant $apprenant,
    Sujet $sujet,
    ?float $note,
    ?string $feedback,
    DateTimeImmutable $datePresentation
   )
   {
    $this->id = $id;
    $this->apprenant = $apprenant;
    $this->sujet = $sujet;
    $this->note = $note;
    $this->feedback = $feedback;
    $this->datePresentation = $datePresentation;
   }

   public function getId(): int{
      return $this->id;
   }

   public function getApprenant():Apprenant {
    return $this->apprenant;
   }

   public function getSujet():Sujet {
    return $this->sujet;
   }

   public function getNote():?float {
    return $this->note;
   }

   public function getFeedback():?string {
    return $this->feedback;
   }

   public function getDatePresentation():DateTimeImmutable {
    return $this->datePresentation;
   }

   public function estNotee():bool{
    return $this->note !== null;
   }


}



?>