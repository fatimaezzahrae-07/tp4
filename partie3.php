<?php
class Personne {
    private string $nom = "";
    private string $prenom = "";
    private string $dateNaissance = "";

    public function __set(string $name, mixed $value): void {
        // TODO : n'autoriser que les propriétés existantes
        if(property_exists($this, $name)){
           if($name==='nom' && (empty($value) || strlen($value)<2)){
            throw new InvalidArgumentException("le nom ne doit pas être vide et doit contenir au moins 2 caractères ");
        }
        if($name==='prenom' && (empty($value) || strlen($value)<2)){
            throw new InvalidArgumentException("le prenom ne doit pas être vide et doit contenir au moins 2 caractères ");
        }
    $this->$name=$value;
        
        }
        else{
            echo "Propriété $name inexistante";
        }
        return;

        
    }

    public function __get(string $name): mixed {
        // TODO : retourner la valeur si la propriété existe, sinon null
        if(property_exists($this, $name)){
            return $this->$name;
        }
        else{
            return null;
        }
    }
    public function __isset(string $name): bool {
        // TODO
        if(property_exists($this, $name)){
            return $this->$name!=="" && isset($this->$name);
        }
        else{
            return false;
        }
    }

    public function __unset(string $name): void {
        // TODO : remettre la propriété à "" (chaîne vide)
         // TODO : retourner la valeur si la propriété existe, sinon null
        if(property_exists($this, $name)){
             $this->$name="";
        }
    }
}

$p = new Personne();
$p->nom = "Hachimi";             
echo $p->nom . '<br>';        
var_dump(isset($p->nom));
unset($p->nom); 
echo '<br>';       
var_dump(isset($p->nom));
echo '<br>';       
$p->telephone = "0600000000";  
