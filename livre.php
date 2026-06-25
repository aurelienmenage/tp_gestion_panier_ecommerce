<?php

require_once "produit.php";

class Livre extends Produit {
    #[Override]
    public function calculerPrixTTC(): float
    {
        return $this->prixHT * 1.05;
    }
    #[Override]
    public function getFraisDePort(): float
    {
        return 2;
    }
}



?>