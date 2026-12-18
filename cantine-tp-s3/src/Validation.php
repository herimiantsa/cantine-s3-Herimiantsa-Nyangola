<?php

declare(strict_types=1);

namespace App;

final class Validation
{
    // R1 : le manampoitra message d'erreur raha diso de null raha marina
    public static function r1(string $client): ?string
    {
        $longueur = mb_strlen($client);

        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }
  // Les couverts : d'abord, seulement des chiffres (1 à 3)
        if (!preg_match('/^[0-9]{1,3}$/', $couverts)) {
            return 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        }

        // Ensuite, entre 1 et 50
        $nombre = (int) $couverts;
        if ($nombre < 1 || $nombre > 50) {
            return 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        }

        return null; // rien à signaler
    }
}