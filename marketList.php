<?php


$chaine = "pain,lait,riz,oeufs";


$liste = explode(",", $chaine);

sort($liste);


if (in_array("riz", $liste)) {
    echo "Le riz est bien dans la liste.\n";
}


$resultat = implode(", ", $liste);
echo $resultat; 