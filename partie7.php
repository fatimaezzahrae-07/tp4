<?php

class Compte {
    protected float $montant; 
    private float $interet;  

    
    public function __construct(float $montantInitial, float $interet) {
        $this->montant = $montantInitial;
        $this->interet = $interet;
    }

    public function un_an(): void {
        $this->montant = $this->montant * (1 + $this->interet / 100);
    }

   
    public function get_montant(): float {
        return $this->montant;
    }

    
    public function deposer(float $montant): void {
        if ($this->estValide($montant)) {
            $this->montant += $montant;
        } else {
            throw new InvalidArgumentException("Le montant du depot doit etre strictement positif.");
        }
    }

    
    private function estValide(float $montant): bool {
        return $montant > 0;
    }

    
    public function retirer(float $montant): void {
        if (!$this->estValide($montant)) {
            throw new InvalidArgumentException("Le montant du retrait doit etre strictement positif.");
        }
        if ($montant > $this->montant) {
            throw new RuntimeException("Solde insuffisant pour effectuer ce retrait.");
        }
        $this->montant -= $montant;
    }
}

// 7.6 : CLASSE FILLE 
class CompteEpargne extends Compte {
    public function afficherSolde(): void {
        echo "<li><strong>Compte Epargne :</strong> " . number_format($this->montant, 2, ',', ' ') . " dirhams</li>" . PHP_EOL;
    }
}

// 6. Creation des deux comptes demandes par l'enonce
$c1 = new Compte(400, 10);   
$c2 = new Compte(2500, 5);   

// 7. Simulation de l'evolution sur 10 ans
for ($i = 1; $i <= 10; $i++) {
    $c1->un_an();
    $c2->un_an();
}

echo "<h3> Resultats de la simulation bancaire (apres 10 ans)</h3>";
echo "<ul>";
echo "<li>Compte 1 (400 DH à 10 %) : " . number_format($c1->get_montant(), 2, ',', ' ') . PHP_EOL;
echo "<li>Compte 2 (2 500 DH à 5 %) :" . number_format($c2->get_montant(), 2, ',', ' ') . PHP_EOL;
echo "</ul>";

echo "<hr>";

echo "<h3> Tests des operations et de la securite</h3>";
echo "<ul>";

$c3 = new Compte(montantInitial: 1000, interet: 3);
$c3->deposer(500);
$c3->retirer(200);
echo "<li>Compte 3 apres depet (500 DH) et retrait (200 DH) : " . number_format($c3->get_montant(), 2, ',', ' ') . " dirhams</li>" . PHP_EOL;

// Test de gestion des exceptions 
try {
    $c3->deposer(-50);
} catch (InvalidArgumentException $e) {
    echo "<li><strong> Exception capturee :</strong> " . $e->getMessage() . "</li>" . PHP_EOL;
}

try {
    $c3->retirer(99999);
} catch (RuntimeException $e) {
    echo "<li><strong> Exception capturee :</strong> " . $e->getMessage() . "</li>" . PHP_EOL;
}

echo "</ul>";
echo "<hr>";

echo "<h3> Test de l'heritage (CompteEpargne) :</h3>";
echo "<ul>";
$epargne = new CompteEpargne(5000, 2);
$epargne->afficherSolde();
echo "</ul>";
?>