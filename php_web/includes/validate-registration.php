<?php

declare(strict_types=1);

/**
 * @param array{name: string, email: string, countryCode: string, phone: string, expertise: string, designation: string} $input
 * @return array{valid: bool, errors: array<string, string>}
 */
function validate_registration(array $input): array
{
    $errors = [];
    $req = static fn(string $v): bool => trim($v) !== '';
    $emailRe = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/';

    if (!$req($input['name'] ?? '')) {
        $errors['name'] = 'Please enter your full name.';
    }
    if (!$req($input['email'] ?? '')) {
        $errors['email'] = 'Please enter your email.';
    } elseif (!preg_match($emailRe, trim($input['email']))) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (!$req($input['countryCode'] ?? '')) {
        $errors['countryCode'] = 'Select your country code.';
    }
    if (!$req($input['phone'] ?? '')) {
        $errors['phone'] = 'Enter your phone number.';
    } elseif (strlen(preg_replace('/\D/', '', $input['phone'])) < 6) {
        $errors['phone'] = 'Enter a valid phone number.';
    }
    if (!$req($input['expertise'] ?? '')) {
        $errors['expertise'] = 'Enter your area of expertise.';
    }
    if (!$req($input['designation'] ?? '')) {
        $errors['designation'] = 'Enter your designation.';
    }

    return ['valid' => $errors === [], 'errors' => $errors];
}
