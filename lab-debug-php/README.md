# lab-debug-php

Ce lab montre comment chercher un problème dans un programme PHP.
On lit le message d'erreur et on vérifie les valeurs du code.

## 1. Besoin du projet technique

Le problème : je veux savoir exactement où se trouve un problème dans un code PHP.

La solution proposée : utiliser les outils de débogage de PHP. On lit les erreurs, on vérifie les valeurs et on suit l'exécution du code.

## 2. Notions et techniques à apprendre

Notions de base :
- Une erreur PHP et son message
- La ligne indiquée par PHP
- Une valeur pendant l'exécution
- La trace d'une exception

Techniques :
- Vérifier la syntaxe avec `php -l`
- Afficher les erreurs avec `error_reporting`
- Vérifier les variables avec `var_dump`
- Suivre une exception avec `getTraceAsString`
- Utiliser un point d'arrêt avec Xdebug, si l'outil est installé et configuré

## 3. Réalisation attendue

Le dossier `examples/calcul-total/` contient un exemple guidé.
Il montre une erreur de calcul volontaire, les étapes pour la trouver et la correction.

## Démarrage rapide

Prérequis : PHP 8.0 ou plus avec l'outil en ligne de commande. Les commandes ont été vérifiées avec PHP 8.4.25.

Depuis la racine du dépôt :

```bash
cd lab-debug-php
php -v
php -r "echo 'Hello, PHP!', PHP_EOL;"
```

Vérifier et lancer l'exemple :

```bash
php -l examples/calcul-total/example.php
php examples/calcul-total/example.php
```

Le programme affiche la valeur reçue, le résultat incorrect et le résultat corrigé.
Si PHP affiche un délai de connexion Xdebug et que vous ne déboguez pas avec un IDE, lancez l'exemple ainsi :

```bash
php -d xdebug.mode=off examples/calcul-total/example.php
```

## Présentation

Le plan se trouve dans [presentation.md](./presentation.md).
