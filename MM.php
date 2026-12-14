<?php

function moyenne(array $notes): float
{
    if (count($notes) === 0) {
        return 0.0;
    }

    return array_sum($notes) / count($notes);
}

function mention(float $moyenne): string
{
    if ($moyenne <= 10) {
        return "Insuffisant";
    } elseif ($moyenne <= 12) {
        return "Passable";
    } elseif ($moyenne <= 14) {
        return "Assez bien";
    } elseif ($moyenne <= 16) {
        return "Bien";
    } else {
        return "Très bien";
    }
}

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
