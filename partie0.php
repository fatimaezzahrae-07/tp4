<?php
class Voiture {
    public $marque;
    public $couleur;

    public function setMarque($m) {
        $this->marque = $m;      // $this = l'objet qui appelle la methode
    }

    public function setCouleur($c){
        $this->couleur=$c;
    }

    public function afficher() {
        echo "Marque : " . $this->marque .'<br>';
        echo "Couleur: " .$this->couleur . '<br>';
    }
}

$v1 = new Voiture();
$v1->setMarque("Toyota");
$v1->setCouleur("Gris");
$v1->afficher();
$v2= new Voiture();
$v2->setMarque("Renult");
$v2->setCouleur("Bleu");
$v2->afficher();
?>