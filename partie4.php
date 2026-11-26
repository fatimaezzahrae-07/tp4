<?php

class Personne {
    public string $nom;
    public string $prenom;
    private string $dateNaissance;
    private string $villeNaissance;
    private string $cin;

    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $villeNaissance,
        string $cin
    ) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->villeNaissance = $villeNaissance;
        $this->cin = $cin; 
    }
    //la fonction getName ete supprime et remplace par __toString()

    private function getAge(): int {
        return (new DateTime($this->dateNaissance))->diff(new DateTime())->y;
    }
     public function __toString(): string {
        return $this->prenom . " " . $this->nom . " (" . $this->getAge() . " ans)";
    }
}
echo '<h3>Affichage</h3>';
$p = new Personne("Nouri", "Yassin", "2005/10/11", "Marrakech", "AB123456");
echo $p . '<br>'; 

echo '<h3>Test de: __toString()</h3>';
class MauvaisEntier {
    public function __toString(): string {
        return 12; // Retourne un entier au lieu d'une chaine
    }
}
echo "Tentative avec retour int  : ";
echo new MauvaisEntier() . PHP_EOL; 
echo '<br><br>';

class MauvaisTableau {
    public function __toString(): string {
        return []; // Retourne un tableau
    }
}

try {
    echo new MauvaisTableau();
} catch (TypeError $e) {
    echo " TypeError : " . $e->getMessage() . PHP_EOL;
}
?>