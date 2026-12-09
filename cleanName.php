<?php

$name = (string) readline("Entrez un prenom avec espace : ");
$nameClean = trim($name);
$nameFormate = ucfirst(strtolower($nameClean));
$nameSum = strlen($nameFormate);

echo $nameFormate."\n";
echo $nameSum."\n";


