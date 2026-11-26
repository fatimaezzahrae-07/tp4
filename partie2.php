<?php
echo '<h3>2.1 Constructeur avec valeurs par defaut</h3>';
class Voiture {
    public string $couleur;
    public int $vitesse;

    public function __construct(string $couleur = "Blanche", int $vitesse = 0) {
        $this->couleur = $couleur;
        $this->vitesse = $vitesse;
    }

    public function afficher(): void {
        echo "Couleur : {$this->couleur} | Vitesse : {$this->vitesse} km/h" .'<br>';
    }
}

$v1 = new Voiture();               // valeurs par defaut
$v2 = new Voiture("Rouge", 50);    // valeurs personnalisees
$v1->afficher();
$v2->afficher();
$v3= new Voiture("Noire");
$v3->afficher();
$v4=new Voiture(120);
$v4->afficher();
class VoiturePersonne{
    public function __construct(
    public string $couleur = "Blanche",
    public int $vitesse = 0
) {}
}
$v=new VoiturePersonne("Jaune",90);
echo 'Promotion: couleur: ' .$v->couleur .' | vitesse: ' .$v->vitesse .'<br><br>';
echo '<h3>2.2 Le piege des deux constructeurs</h3>';
class Personne {
    public function __construct(public string $nom="",public string $prenom=""){
        echo "Creation " . __CLASS__ . PHP_EOL;
    }
    public static function depuisTableau(array $data):self{
        return new self($data['nom'] ?? '',$data['prenom'] ?? '');
    }
    //2.3.d
    public function __destruct()
    {
        echo "Deduire" . __CLASS__ .$this->prenom .$this->nom;
}
}
$vide=new Personne();
$sara= new Personne("Alaoui","Sara");
echo '<br>';
$omar=Personne::depuisTableau(['nom'=>'Idrissi','prenom'=>'Omar']);

?>
<?php
echo '<h3>2.3 Le destructeur</h3>';
class Voiture2 {
    public function __construct(public string $couleur) {
        echo "Voiture {$this->couleur} créée." . '<br>';
    }

    public function __destruct() {
        echo "Voiture {$this->couleur} détruite." . '<br>';
    }
}

$maVoiture = new Voiture2("Blanche");
//unset($maVoiture);         //dans 2.3.b on va supprime cette instruction
echo "Fin du script." .'<br>';
$a=new Voiture2("Noir");
$b=new Voiture2("Bleu")
?>
