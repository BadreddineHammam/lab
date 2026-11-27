# Exemple : déboguer un calcul

Cet exemple contient une erreur logique volontaire.
Le programme donne `28`, mais le bon total est `75`.

## Lancer l'exemple

Depuis le dossier `lab-debug-php` :

```bash
php -l examples/calcul-total/example.php
php examples/calcul-total/example.php
```

## Étapes

1. Vérifier que la syntaxe est correcte.
2. Lire les valeurs affichées par `var_dump`.
3. Comparer le total affiché au total attendu.
4. Lire la fonction `calculerTotal`.
5. Comparer le résultat avant et après la correction.

Les valeurs d'entrée sont correctes. L'erreur se trouve dans le calcul : il faut multiplier le prix par la quantité, et non les additionner.
