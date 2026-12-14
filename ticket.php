<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/fonctions.php';

$titre = "Ticket de caisse";
include __DIR__ . '/header.php';

$kombo =["Sarah","Naomie","Dave"];


for($i = 0; $i < count($kombo); $i++){
    
    $pesaMbote = direBonjour($kombo[$i]);
    echo $pesaMbote."\n";
}



// Ticket de caisse
$articles = [
    "Pain" => 2300,
    "Lait" => 2500,
    "Riz"  => 4000,
];

echo "\n===== " . NOM_BOUTIQUE . " =====\n";

foreach ($articles as $nom => $prix) {
    echo str_pad($nom, 10) . str_pad(number_format($prix, 2, ",", " "), 12, " ", STR_PAD_LEFT) . "\n";
}

$totalHT = array_sum($articles);
$totalTTC = prixTTC($totalHT, TAUX_TVA);

echo str_repeat("-", 22) . "\n";
echo str_pad("Total HT", 10) . str_pad(number_format($totalHT, 2, ",", " "), 12, " ", STR_PAD_LEFT) . "\n";
echo str_pad("TVA " . TAUX_TVA . " %", 10) . str_pad(number_format($totalTTC - $totalHT, 2, ",", " "), 12, " ", STR_PAD_LEFT) . "\n";
echo str_pad("Total TTC", 10) . str_pad(number_format($totalTTC, 2, ",", " "), 12, " ", STR_PAD_LEFT) . "\n\n";

echo prixTTC(1000) . "\n";      // taux par défaut (18 %) : 1180
echo prixTTC(1000, 5.5) . "\n"; // taux personnalisé (5,5 %) : 1055

include __DIR__ . '/footer.php';
