<?php



function direBonjour(string $prenom): string
{
    return "Bonjour, " . $prenom . " !";
}

$kombo =["Sarah","Naomie","Dave"];


for($i = 0; $i < count($kombo); $i++){
    
    $pesaMbote = direBonjour($kombo[$i]);
    echo $pesaMbote."\n";
}



// $tabprix = [2300,2500,4000];
// $total = array_sum($tabprix);

// $decima = (float) round($total);

// echo $decima;





function prixTTC(float $ht, float $taux = 18): float
{
    return $ht * (1 + $taux / 100);
}

echo prixTTC(1000) . "\n";      // taux par défaut (18 %) : 1180
echo prixTTC(1000, 5.5) . "\n"; // taux personnalisé (5,5 %) : 1055
