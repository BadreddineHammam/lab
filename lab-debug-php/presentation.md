---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Grotesk:wght@500;600;700&display=swap');
  :root { --ink: #10243e; --blue: #0866c6; --aqua: #00a9b7; --lime: #c8e93a; --paper: #f6f9fc; --muted: #64748b; }
  section { font-family: 'DM Sans', Arial, sans-serif; color: var(--ink); background: var(--paper); padding: 54px 70px 50px; font-size: 24px; line-height: 1.35; }
  h1, h2, h3 { font-family: 'Space Grotesk', Arial, sans-serif; color: var(--ink); }
  h1 { font-size: 54px; letter-spacing: -1.8px; margin: 0 0 12px; }
  h2 { font-size: 36px; letter-spacing: -1px; margin: 0 0 25px; }
  h3 { font-size: 23px; margin: 0 0 9px; color: var(--blue); }
  h2::after { content: ''; display: block; width: 56px; height: 5px; margin-top: 11px; background: var(--lime); border-radius: 4px; }
  p, li { font-size: 23px; }
  ul { padding-left: 1.15em; }
  li { margin: 9px 0; }
  strong { color: var(--blue); }
  table { width: 100%; border-collapse: separate; border-spacing: 0; overflow: hidden; border-radius: 12px; font-size: 20px; }
  th { background: var(--blue); color: white; padding: 12px 16px; text-align: left; }
  td { padding: 13px 16px; background: white; border-bottom: 2px solid var(--paper); }
  tr:last-child td { border-bottom: 0; }
  code { font-size: 17px; }
  a { color: var(--blue); }
  section::after { color: var(--blue); font-weight: 700; }
  section.title { color: white; background: linear-gradient(125deg, #06264a 0%, #0866c6 62%, #00a9b7 100%); }
  section.title h1, section.title h2, section.title strong { color: white; }
  section.title h2::after { background: var(--lime); }
  section.title::before { content: ''; position: absolute; width: 520px; height: 520px; border: 70px solid rgba(200,233,58,.22); border-radius: 50%; right: -210px; top: -260px; }
  section.dark { color: #eef7ff; background: #10243e; }
  section.dark h1, section.dark h2, section.dark h3, section.dark strong { color: white; }
  section.dark h2::after { background: var(--lime); }
  section.dark td { color: var(--ink); }
  .logos { position: absolute; top: 44px; right: 65px; display: flex; gap: 18px; align-items: center; }
  .logos img { height: 46px; max-width: 130px; object-fit: contain; }
---

<!-- _class: title -->

<div class="logos"><img src="../lab-product-backlog/images/ofppt-logo.png" alt="Logo OFPPT"><img src="../lab-product-backlog/images/solicode-logo.png" alt="Logo Solicode"></div>

# lab-debug-php
## Trouver un problème dans un code PHP

**Étudiant :** Mohammed Yassir Mesbahi  
**Encadrant :** ES-SARRAJ Fouad

---

## Plan

1. Introduction et stack technique
2. Définitions
3. Problème
4. Solution et démonstration

---

## Introduction et stack technique

Ce lab montre comment chercher un problème dans un code PHP.

- PHP CLI lance le programme dans le terminal.
- `php -l` vérifie la syntaxe.
- `var_dump` affiche les valeurs.
- Xdebug peut aider avec des points d'arrêt.

**Version vérifiée :** PHP 8.4.25  
**Prérequis :** PHP 8.0 ou plus

---

## Démarrage rapide

Depuis le dossier `lab-debug-php` :

```bash
php -v
php -r "echo 'Hello, PHP!', PHP_EOL;"
```

Le résultat du deuxième test est `Hello, PHP!`.

---

## Définitions

- **Déboguer** : chercher la cause d'un problème dans le code.
- **Erreur de syntaxe** : PHP ne peut pas lire le code.
- **Erreur d'exécution** : un problème arrive quand le code fonctionne.
- **Valeur** : le contenu d'une variable.
- **Trace** : la liste des appels avant une exception.
- **Point d'arrêt** : une pause dans le code avec un débogueur.

---

<!-- _class: dark -->

## Problème

**Besoin :** savoir exactement où se trouve un problème dans un code PHP.

Le message d'erreur ou le comportement précis du programme n'a pas été donné.
L'exemple suivant est une démonstration simple. Ce n'est pas le code réel de l'étudiant.

---

## Étape 1 : vérifier la syntaxe

Dans le terminal, lancer :

```bash
php -l examples/calcul-total/example.php
```

PHP indique si le fichier contient une erreur de syntaxe.
S'il y a une erreur, lire le nom du fichier et le numéro de ligne.

---

## Étape 2 : vérifier les valeurs

`var_dump` affiche le type et la valeur d'une variable :

```php
var_dump($prix);
var_dump($quantite);
```

Ajouter ces lignes avant le calcul.
Elles aident à voir les valeurs reçues par le code.

---

## Démonstration : trouver l'erreur

Le prix est `25`. La quantité est `3`.
Le résultat attendu est `75`.

```php
function calculerTotal(float $prix, int $quantite): float
{
    return $prix + $quantite; // Erreur volontaire
}
```

`var_dump` montre que les entrées sont correctes.
Le calcul fautif est dans cette fonction : elle additionne les valeurs.

---

<!-- _class: dark -->

## Solution

Suivre ces étapes :

1. Reproduire le problème.
2. Lire le message et le numéro de ligne.
3. Vérifier la syntaxe avec `php -l`.
4. Afficher les valeurs avec `var_dump`.
5. Trouver la première valeur incorrecte.
6. Corriger la ligne et relancer le programme.

Pour le calcul de l'exemple, il faut multiplier le prix par la quantité :

```php
return $prix * $quantite;
```

Une exception peut aussi afficher sa trace avec `getTraceAsString()`.
Xdebug peut mettre le programme en pause sur un point d'arrêt.
