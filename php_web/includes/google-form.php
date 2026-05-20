<?php

declare(strict_types=1);

/**
 * Google Form field mapping - set entry IDs in .env (see GOOGLE_FORM_SETUP.md).
 *
 * @return array{action: string, fields: array<string, string>}
 */
function get_google_form_config(): array
{
    return [
        'action' => env(
            'GOOGLE_FORM_ACTION',
            'https://docs.google.com/forms/d/e/PLACEHOLDER_FORM_ID/formResponse'
        ),
        'fields' => [
            'name' => env('GOOGLE_FORM_ENTRY_NAME', 'entry.PLACEHOLDER_NAME'),
            'email' => env('GOOGLE_FORM_ENTRY_EMAIL', 'entry.PLACEHOLDER_EMAIL'),
            'countryCode' => env('GOOGLE_FORM_ENTRY_COUNTRY_CODE', 'entry.PLACEHOLDER_COUNTRY_CODE'),
            'phone' => env('GOOGLE_FORM_ENTRY_PHONE', 'entry.PLACEHOLDER_PHONE'),
            'expertise' => env('GOOGLE_FORM_ENTRY_EXPERTISE', 'entry.PLACEHOLDER_EXPERTISE'),
            'designation' => env('GOOGLE_FORM_ENTRY_DESIGNATION', 'entry.PLACEHOLDER_DESIGNATION'),
        ],
    ];
}
