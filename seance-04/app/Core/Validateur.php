<?php

namespace App\Core;

use DateTime;

class Validateur
{
    public static function obligatoire(string $valeur): bool
    {
        return trim($valeur) !== '';
    }

    public static function email(string $valeur): bool
    {
        return filter_var($valeur, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function date(string $valeur): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $valeur);
        return $date !== false && $date->format('Y-m-d') === $valeur;
    }
}
