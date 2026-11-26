# ==============================Partie1=================================
*pour partie 1:*

  echo $p->cin;
Fatal error: Uncaught Error: Cannot access private property Personne::$cin in C:\xampp\htdocs\tp4\partie1.php:48 Stack trace: #0 {main} thrown in C:\xampp\htdocs\tp4\partie1.php on line 48.

 echo $p->dateNaissance;
Fatal error: Uncaught Error: Cannot access private property Personne::$dateNaissance in C:\xampp\htdocs\tp4\partie1.php:49 Stack trace: #0 {main} thrown in C:\xampp\htdocs\tp4\partie1.php on line 49.

 echo $p->getAge();
Fatal error: Uncaught Error: Call to private method Personne::getAge() from global scope in C:\xampp\htdocs\tp4\partie1.php:50 Stack trace: #0 {main} thrown in C:\xampp\htdocs\tp4\partie1.php on line 50.
*1.1* Il va marcher tant que les 3 lignes restent en commentaire:
$p->cin : Cannot access private property$p->dateNaissance : Cannot access private property$p->getAge() : Call to private method.
*1.2* Oui c'est dangereux. En public, n'importe qui peut lire et modifier le cin. Risque de vol d'identite.
*1.3* Non, elle n'est pas inutile. private = utilisable a l'interieur de la classe seulement.
1.4Non, aucun changement depuis l'exterieur. echo $p->cin; reste interdit.
La seule difference : protected devient accessible pour les classes filles,mais pour private non.

# ==============================Partie2=================================
*2.1.a* Dans new Voiture("Noir") =>Il va donner Couleur: Noir | Vitesse:0km/h.
Dans  new Voiture(120) :
Probleme de typage. Le 1er parametre attend un string.Sans strict_types : PHP convertit 120 en "120". ca ne plante pas, mais c'est illogique : une couleur = "120".

*2.1.b* Meme resultat, en moins de code.

*2.3.a* l'ordre est :
Voiture Blanche créée.
Voiture Blanche détruite.
Fin du script.
*2.3.b* apres la suppression de  'unset($maVoiture)' l'ordre est :
Voiture Blanche créée.
Fin du script.
Voiture Blanche détruite.
*2.3.c* l'ordre  sous forme:
Voiture Blanche créée.
Fin du script.
Voiture Noir créée.
Voiture Bleu créée.
Voiture Bleu détruite.
Voiture Noir détruite.
Voiture Blanche détruite

# ==============================Partie3=================================
*3.2* Sans --set()  on a un erreur de l'acces et le php bloque l'acces depuis l'exterieur de la classe

*3.3* oui, il peut casser l'encapsulation 

# ==============================Partie4=================================
*4.1* parce que __toString() est dans la classe Personne
private signifie qu'il est interdit depuis l'exterieur, mais autorise depuis l'interieure de la classe

*4.2* -sans strict_types: l'entier est coverti en chaine(12->"12") pas d'erreur
      -avec declare(strict_types=1) ou si on retrourne un array:TypeError:__toString() must return a string value

# ==============================Partie5=================================

*5.1 Le mot de passe figure-t-il dans la chaine serialisee ?*
=> Non

*5.2* Sans__serialize():la propriete privee est serialisee avec le nom de la classe dedams 

*5.3* Apres unserialize, $motDePasse vaut "" car on ne restaure jamais un mot de passe en clair, on demande une re-authentification.

*5.4* Il ne faut jamais appeler unserialize() sur des donnees utilisateur car un attaquant peut instancier des classes arbitraires et declencher leurs methodes magiques pour executer du code (PHP Object Injection)

# ==============================Partie6=================================

*6.1.b* On ne peut pas appeler $c->miauler() sur un Chien car miauler() n'existe que dans la classe soeur Chat

*6.2.a* Sans parent::__construct($nom), on obtient une erreur car le constructeur de la fille remplace celui du parent sans l'appeler, donc $nom reste non initialise.6.2.b $nom est protected et non private pour que la classe fille Etudiant puisse y acceder directement.6.3.a Les trois tentatives echouent car on ne peut ni redefinir une methode final, ni heriter d'une classe final, ni modifier une propriete readonly

*6.3.b* On utilise readonly pour une valeur qui ne doit plus changer apres creation, et final pour empecher qu'une methode ou classe critique soit detournee par heritage

*6.4.a* On ne peut pas appeler getAge() depuis Etudiant car une methode private n'est accessible que dans la classe qui la declare

*6.4.b* On ne peut pas acceder a $this->dateNaissance depuis Etudiant car un attribut private reste invisible meme pour les classes filles

*6.4.c* L'avantage de parent::__toString() est de reutiliser le code du parent sans le dupliquer (principe DRY)

# ==============================Partie4=================================

*7.1* L'erreur est une erreur de syntaxe car il manque un operateur entre $this->montant

*7.2* La bonne formule est montant * (1 + t / 100) car l'ancienne multipliait le montant par lui-meme et faussait le calcul

*7.3* L'inversion des parametres du constructeur est un bug silencieux car les deux sont numeriques, donc PHP ne detecte aucune erreur mais le resultat est faux

*7.4* Apres 10 ans, $c1 vaut 1 037,50 DH et $c2 vaut 4 072,24 DH

*7.5* deposer() est publique et utilise estValide() en interne, mais appeler estValide() de l'exterieur provoque une erreur car elle est private

*7.6* L'attribut $montant doit etre protected dans Compte pour que CompteEpargne puisse le lire

*7.7* retirer() lance une exception si le solde est insuffisant ou si le montant est inferieur ou egal a zero.
Synthese 1: Une classe est un modele, un objet est une instance concrete de ce modele creee avec new.
Synthese 2: La POO apporte une meilleure organisation, une reutilisation du code et une maintenance facilitee.
Synthese 3:On met les attributs en private / protected pour appliquer l'encapsulation et controler l'acces aux donnees.
Synthese 4: private n'est accessible que dans la classe declarante, tandis que protected est aussi accessible dans les classes filles.
Synthese 5:Une methode magique doit etre public, sauf *construct, *destruct et __clone qui peuvent etre privees.