<?php

require_once __DIR__ . '/fonctions.php';

$titre = "Moyennes de la classe";
include __DIR__ . '/header.php';

$banaClass = [
    [
        "Nom" => "Ngalangala",
        "Notes" => [20, 12, 19]
    ],
    [
        "Nom" => "Kamanda",
        "Notes" => [18, 15, 6]
    ],
    [
        "Nom" => "Furah",
        "Notes" => [19, 20, 11]
    ]
];

$gmoy = 0;

foreach ($banaClass as $eleve) {
    $moy = moyenne($eleve["Notes"]);

    echo $eleve["Nom"] . "  " . round($moy, 2) . "  " . mention($moy) . "\n";

    if ($gmoy < $moy) {
        $gmoy = $moy;
    }
}

echo "Meilleure moyenne : " . round($gmoy, 2) . " (" . mention($gmoy) . ")\n";

include __DIR__ . '/footer.php';
