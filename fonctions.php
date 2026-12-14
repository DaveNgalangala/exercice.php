<?php

function direBonjour(string $prenom): string
{
    return "Bonjour, " . $prenom . " !";
}

function prixTTC(float $ht, float $taux = 18): float
{
    return $ht * (1 + $taux / 100);
}

function demanderOuiNon(string $question): bool
{
    do {
        echo $question . " (o/n) : ";
        $reponse = strtolower(trim((string) fgets(STDIN)));
    } while ($reponse !== "o" && $reponse !== "n");

    return $reponse === "o";
}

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
