<?php 

$tonMot = (string) readline("Entrez un palindrome : ");
$verif = strrev($tonMot);
//print_r($verif);

if($tonMot == $verif){
    echo "C'est un palindrome";
}elseif($tonMot != $verif){
    echo "Ce n'est pas un palindrome";
}