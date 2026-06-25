<?php


abstract class Produit {

    protected string $nom;
    protected float $prixHT;

    public function __construct(string $nom, float $prixHT)
    {
        $this->nom = $nom;
        $this->prixHT = $prixHT;
    }

    abstract public function calculerPrixTTC(): float;
    public function getNom(): string {
        return $this->nom;
    }
    public function getPrixHT(): float {
        return $this->prixHT;
    }
    public function getFraisDePort(): float {
        return 0;
    }

}

















?>














