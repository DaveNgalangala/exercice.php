<?php

require_once __DIR__ . '/fonctions.php';

if (demanderOuiNon("Veux-tu continuer ?")) {
    echo "Tu as répondu oui.\n";
} else {
    echo "Tu as répondu non.\n";
}
