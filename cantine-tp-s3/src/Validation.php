<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Validation
{
    // R1 : renvoie un message d'erreur, ou null si tout est correct.
    public static function r1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        // Le nom : de 1 à 40 caractères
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

        // Le menu : il doit exister dans la table menus
        $st = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $st->execute([$menu]);
        if ((int) $st->fetchColumn() === 0) {
            return "R1 : ce menu n'existe pas.";
        }

        return null; // rien à signaler
    }
     public static function jour(string $texte): ?int
    {
        // Format exact AAAA-MM-JJ
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $texte, $m)) {
            return null;
        }
        $annee = (int) $m[1];
        $mois = (int) $m[2];
        $jour = (int) $m[3];

        // La date doit exister (refuse le 2026-02-30)
        if (!checkdate($mois, $jour, $annee)) {
            return null;
        }

        // Nombre de jours depuis 1970 (sans lire l'horloge)
        return intdiv(gmmktime(0, 0, 0, $mois, $jour, $annee), 86400);
    }

    // R2 : renvoie un message d'erreur, ou null si les dates sont correctes.
    public static function r2(?int $debut, ?int $fin): ?string
    {
        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent exister et être au format AAAA-MM-JJ.';
        }

        return null;
    }
}