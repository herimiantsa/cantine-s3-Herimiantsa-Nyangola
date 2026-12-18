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

        return null; // rien à signaler
    }
}