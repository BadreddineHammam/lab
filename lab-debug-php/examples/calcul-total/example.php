<?php
declare(strict_types=1);

function calculerTotal(float $prix, int $quantite): float
{
    return $prix + $quantite; // Erreur volontaire : il faut multiplier.
}

function calculerTotalCorrige(float $prix, int $quantite): float
{
    return $prix * $quantite ;
}

$prix = 25.0;
$quantite = 3;
var_dump($prix);
var_dump($quantite);

$total = calculerTotal($prix, $quantite);
$totalCorrige = calculerTotalCorrige($prix, $quantite);

echo "Valeurs reçues :\n";
var_dump($prix, $quantite);

printf("Total avec le calcul fautif : %.2f\n", $total);
printf("Total attendu : %.2f\n", $prix * $quantite);
printf("Total après correction : %.2f\n", $totalCorrige);
