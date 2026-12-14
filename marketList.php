<?php


$chaine = "pain,lait,riz,oeufs";


$liste = explode(",", $chaine);

sort($liste);


if (in_array("riz", $liste)) {
    echo "Le riz est bien dans la liste.\n";
}


$resultat = implode(", ", $liste);
echo $resultat;

// Ce fichier n'existe pas : include affiche un avertissement mais le script continue
include __DIR__ . '/fichier_inexistant.php';

echo "\nLe script continue après l'include raté.\n";

// Ce fichier n'existe pas non plus : require provoque une erreur fatale et arrête le script
require __DIR__ . '/fichier_inexistant.php';

echo "\nCette ligne ne s'affichera jamais.\n";

