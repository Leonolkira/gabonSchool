<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class StrongPassword implements Rule
{
    public function passes($attribute, $value)
    {
        // Vérifier la longueur minimale
        if (strlen($value) < 8) {
            return false;
        }

        // Vérifier la présence d'au moins une minuscule
        if (!preg_match('/[a-z]/', $value)) {
            return false;
        }

        // Vérifier la présence d'au moins une majuscule
        if (!preg_match('/[A-Z]/', $value)) {
            return false;
        }

        // Vérifier la présence d'au moins un chiffre
        if (!preg_match('/[0-9]/', $value)) {
            return false;
        }

        // Vérifier la présence d'au moins un caractère spécial
        // if (!preg_match('/[@$!%*?&]/', $value)) {
        //     return false;
        // }

        return true;
    }

    public function message()
    {
        return 'Le :attribute doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre .';
    }
    //et un caractère spécial (@$!%*?&)
}