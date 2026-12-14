<?php

function demanderOuiNon(string $question): bool
{
    do {
        echo $question . " (o/n) : ";
        $reponse = strtolower(trim((string) fgets(STDIN)));
    } while ($reponse !== "o" && $reponse !== "n");

    return $reponse === "o";
}

if (demanderOuiNon("Veux-tu continuer ?")) {
    echo "Tu as répondu oui.\n";
} else {
    echo "Tu as répondu non.\n";
}
