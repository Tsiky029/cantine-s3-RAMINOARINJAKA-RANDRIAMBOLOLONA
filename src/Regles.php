<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

class Regles
{

    public static function lireDate(string $texte): ?DateTimeImmutable
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $texte)) {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        // PHP "corrige" 2026-02-30 en 2026-03-02 : on compare pour le détecter.
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }
        return $date;
    }

    public static function verifierR1(PDO $pdo, array $saisie): ?string
    {
        $longueur = mb_strlen($saisie['client'], 'UTF-8');
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit faire de 1 à 40 caractères.';
        }

        if (!preg_match('/^\d+$/D', $saisie['couverts'])
            || (int) $saisie['couverts'] < 1
            || (int) $saisie['couverts'] > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        $requete = $pdo->prepare('SELECT 1 FROM menus WHERE code = ?');
        $requete->execute([$saisie['menu']]);
        if ($requete->fetchColumn() === false) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    public static function verifierR2(array $saisie): ?string
    {
        $debut = self::lireDate($saisie['date_debut']);
        $fin   = self::lireDate($saisie['date_fin']);

        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }
        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }
        
        $duree = $debut->diff($fin)->days + 1;
        if ($duree > 5) {
            return 'R2 : la durée est de 5 jours au plus.';
        }

        return null;
    }
}