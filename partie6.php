<?php

echo "=== 6.1 DECOUVERTE DE L'HERITAGE ===" . PHP_EOL;

class Animal {
    public function manger(): void {
        echo "Je mange." . PHP_EOL;
    }
}

class Chien extends Animal {
    public function aboyer(): void {
        echo "Wouf !" . PHP_EOL;
    }
}

// 6.1.a : Ajout de la classe Chat 
class Chat extends Animal {
    public function miauler(): void {
        echo "Miaou !" . PHP_EOL;
    }
}

$c = new Chien();
echo "<br>";
$c->manger();    
echo "<br>";
$c->aboyer();
echo "<br>";
(new Chat())->miauler(); 
echo "<br>";


try {
    // 6.1.b : $c->miauler(); 
    // Erreur : Un Chien ne possede pas la methode miauler() 

    $c->miauler(); 
} catch (Error $e) {
    echo "Erreur 6.1.b : " . $e->getMessage() . PHP_EOL;
}

echo "<br><hr>" . PHP_EOL;


// 6.2 parent:: et redefinition de methode


echo "=== 6.2 parent:: ET REDEFINITION ===" . PHP_EOL;

class Personne1 {
    public function __construct(protected string $nom) {}

    public function presentation(): string {
        return "Je suis " . $this->nom;
    }
}

class Etudiant extends Personne1{
    private string $filiere;

    public function __construct(string $nom, string $filiere) {
        // Appelle explicitement le constructeur de la classe mère
        parent::__construct($nom);
        $this->filiere = $filiere;
    }

    public function presentation(): string {
        return parent::presentation() . ", étudiant en " . $this->filiere;
    }
}

$e1 = new Etudiant("Ahmed", "Informatique");
echo "<br>";
echo $e1->presentation() . PHP_EOL; 
echo "<br>";

// 6.2.a : Demonstration de l'oubli de parent::__construct()
class EtudiantOubli extends Personne1 {
    private string $filiere;

    public function __construct(string $nom, string $filiere) {
        // parent::__construct($nom); 
        $this->filiere = $filiere;
    }
}

try {
    $e = new EtudiantOubli("Ahmed", "Informatique");
    echo $e->presentation() . PHP_EOL; 
} catch (Error $err) {
    echo "Erreur 6.2.a : " . $err->getMessage() . PHP_EOL;
}

echo "<br><hr>" . PHP_EOL;

echo "=== 6.3 final et readonly ===" . PHP_EOL;

class Base {
    final public function afficher(): void {
        echo "Méthode finale (ne peut pas être redéfinie)" . PHP_EOL;
    }
}

final class Outil {
    public const VERSION = "1.0";
}

class Produit {
    public string $reference;

    public function __construct(string $reference) {
        $this->reference = $reference; 
    }
}
echo "<br>";
(new Base())->afficher();
echo "<br>";
echo "Outil version : " . Outil::VERSION . PHP_EOL;
echo "<br>";
$p = new Produit("REF-001");
echo "Reference du produit : " . $p->reference . PHP_EOL;
echo "<br><hr>" . PHP_EOL;


// 6.4 EXERCICE PRINCIPAL : Etudiant extends Personne
echo "=== 6.4 EXERCICE PRINCIPAL (Etudiant extends Personne) ===" . PHP_EOL;
echo "<br>";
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
        $this->dateNaissance  = $dateNaissance;
        $this->villeNaissance = $villeNaissance;
        $this->cin = $cin;
    }
    protected function getAge(): int {
        $naissance = new DateTime($this->dateNaissance);
        $aujourdhui = new DateTime();
        return $naissance->diff($aujourdhui)->y;
    }

    public function __toString(): string {
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";
    }
}

class Etudiant2 extends Personne {
    private string $cne;

    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $villeNaissance,
        string $cin,
        string $cne
    ) {
        parent::__construct($nom, $prenom, $dateNaissance, $villeNaissance, $cin);
        $this->cne = $cne;
    }

    // 2. Assesseur getCne()
    public function getCne(): string {
        return $this->cne;
    }

    // 3. Redefinition de __toString() 
    public function __toString(): string {
        return parent::__toString() . " - CNE : " . $this->cne;
    }

    public function ageDansDeuxAns(): int {
        return $this->getAge() + 2; 
    }
}

// 4. Declaration du tableau de 5 etudiants et affichage via foreach
$etudiants = [
    new Etudiant2("Alaoui", "Sara", "2004-05-14", "Marrakech", "EE123456", "R130000001"),
    new Etudiant2("Benali", "Youssef", "2003-11-02", "Casablanca", "BK654321", "R130000002"),
    new Etudiant2("Idrissi", "Omar", "2004-01-27", "Fes", "CD112233", "R130000003"),
    new Etudiant2("Tazi", "Salma", "2003-08-19", "Rabat", "A998877", "R130000004"),
    new Etudiant2("Chraibi", "Hamza", "2004-03-30", "Beni Mellal", "T445566", "R130000005")
];

foreach ($etudiants as $e) {
    echo $e . PHP_EOL;
    echo "<br>";
}

echo "<br>";
echo "Test methode personnalisee : Dans deux ans, " . $etudiants[0]->prenom . " aura " . $etudiants[0]->ageDansDeuxAns() . " ans." . PHP_EOL;


?>