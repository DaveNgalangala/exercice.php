<?php
$eleve = [
    [
        "Nom" => "Nkwey",
        "Prenom" => "Salem",
        "age" => 39 ,
        "Note" => [10,12,20]

    ]
];

$Notes = [10, 12, 20, 15, 18];

$BaEleves = [
    [
        "Nom" => "Kasongo",
        "age" => 25 
    ],
    [
        "Nom" => "Mawanga",
        "age" => 25 
    ],
    [
        "Nom" => "Kamanda",
        "age" => 12 
    ]
];

$nom = "Dave";
$age = 30;
$ville = "Kinshasa";
$man = true; // Je suis un homme

$prix = 250;
$tva = 0.18;
$TTC = $prix * (1 + $tva);

echo "Je m'appelle " . $nom . ", j'ai " . $age . " ans et j'habite à " . $ville . ". \n";
echo "Le prix HT est de " . $prix . " FC et la TVA est de " . ($TTC - $prix) . " FC.\n";
echo "Le prix TTC est de " . $TTC . " FC.\n";

var_dump($nom);
var_dump($age);
var_dump($tva);
var_dump($man); // Je suis un homme

$temp = $nom;
$nom = $ville;
$ville = $temp;

echo "Après l'échange, je m'appelle " . $nom . " et j'habite à " . $ville . ".\n";
echo  $eleve[0]["Prenom"] . " a " . $eleve[0]["Note"][1] . " en maths.\n";

count($Notes);
echo "La premiere note est ".$Notes[0]." et la derniere est ".$Notes[4] ."\n";
$Notes [] = 5 ;
print_r($Notes); 

echo "\n le premier eleve s'appelle ". $BaEleves[0]["Nom"]."\n";
$BaEleves[2]["age"] = 10 ; 
print_r($BaEleves);
