<?php

class Validation
{
    public static function validateEmail(string $email): bool
    {
        return filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        ) !== false;
    }

    public static function validatePassword(
        string $password
    ): bool {
        // At least 8 characters
        // At least one uppercase letter
        // At least one lowercase letter
        // At least one number

        return preg_match(
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/',
            $password
        ) === 1;
    }

    public static function validateName(string $name): bool
    {
        return preg_match(
            "/^[a-zA-Z ]{2,50}$/",
            $name
        ) === 1;
    }

    public static function validatePhone(string $phone): bool
    {
        return preg_match(
            '/^\+?[0-9]{10,15}$/',
            $phone
        ) === 1;
    }

    public static function validateAge(int $age): bool
    {
        return $age >= 18 && $age <= 120;
    }
}