<?php

echo"====== Menu de Dave ======\n";

echo" 1. Avoir le numéro de Dave. \n";
echo" 2. Donner de l'argent à Dave. \n";
echo" 3. Chercher problème à Dave. \n";

$pona = (int) readline("Entrer votre choix : ");
if($pona == 1){
    echo "Tiens ma belle, 0840735335 ";
}elseif($pona == 2){
    echo "Merci beaucoup, tu me sauve la vie";
}else{
    echo "Pardon, J'ai faim, faut me laisser tranquille";
}