<?php
//Visibilite et encapsulation : la classe Personne
echo '<h3> Partie 1:Visibilite et encapsulation : la classe Personne</h3>';
class Personne {

    // ----- Attributs publics -----
    public string $nom;
    public string $prenom;

    // ----- Attributs prives -----
    private string $dateNaissance;   // format "AAAA-MM-JJ"
    private string $villeNaissance;
    private string $cin;

    // ----- Constructeur -----
    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $villeNaissance,
        string $cin
    ) {
        // TODO : initialiser les 5 attributs avec $this->
        $this->nom=$nom;
        $this->prenom=$prenom;
        $this->dateNaissance=$dateNaissance;
        $this->villeNaissance=$villeNaissance;
        $this->cin=$cin;
    }

    // ----- Methode publique -----
    public function getName(): string {
        // TODO : retourner "Prenom Nom"
        return $this->prenom  ." " .$this->nom;
    }

    // ----- Methode privee -----
    private function getAge(): int {
        // TODO : calculer l'age avec DateTime
        $naissance = new DateTime($this->dateNaissance);
         $aujourdhui = new DateTime();
        return $naissance->diff($aujourdhui)->y;
    }
    
}
$p = new Personne("Hachimi", "Sara", "2000-05-14", "Marrakech", "EE123456");

echo $p->getName() .'<br>';  
echo $p->nom . PHP_EOL;
//echo $p->cin;
//echo $p->dateNaissance;
//echo $p->getAge();
?>