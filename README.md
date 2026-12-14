Dave NGALANGALA 

Ce dépôt rassemble mes exercices PHP et suit mon apprentissage.

Dépôt : https://github.com/DaveNgalangala/exercice.php



## Mes fonctions (fonctions.php)

Les fonctions écrites au chapitre 10 sont regroupées dans `fonctions.php`.
Pour les utiliser dans un exercice :

```php
require_once __DIR__ . '/fonctions.php';
```

| Fonction | Rôle | Utilisée dans |
|---|---|---|
| `direBonjour(string $prenom): string` | Renvoie une salutation, par exemple « Bonjour, Sarah ! ». | `ticket.php` |
| `prixTTC(float $ht, float $taux = 18): float` | Calcule le prix TTC à partir du prix HT. Le taux vaut 18 % s'il n'est pas précisé. | `ticket.php` |
| `demanderOuiNon(string $question): bool` | Pose la question tant que la réponse n'est pas `o` ou `n`. Renvoie `true` pour `o`, `false` pour `n`. | `OuiNon.php` |
| `moyenne(array $notes): float` | Renvoie la moyenne d'un tableau de notes, ou `0` si le tableau est vide. | `MM.php` |
| `mention(float $moyenne): string` | Renvoie la mention : Insuffisant (≤ 10), Passable (≤ 12), Assez bien (≤ 14), Bien (≤ 16), Très bien (> 16). | `MM.php` |

## include ou require ?

Les deux chargent un autre fichier PHP. La différence apparaît quand le fichier n'existe pas (démonstration dans `marketList.php`) :

| | `include` | `require` |
|---|---|---|
| Fichier manquant | Avertissement (`Warning`) | Erreur fatale (`Fatal error`) |
| Suite du script | Le script **continue** | Le script **s'arrête** |
| À utiliser pour | Un fichier facultatif, comme `header.php` ou `footer.php` | Un fichier indispensable, comme `fonctions.php` ou `config.php` |

Les variantes `include_once` et `require_once` font la même chose, mais ne chargent le fichier qu'une seule fois, même s'il est inclus plusieurs fois.