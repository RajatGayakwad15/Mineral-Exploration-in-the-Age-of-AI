<?php

declare(strict_types=1);

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    return '/' . ltrim($path, '/');
}

/** @return array<string, string> */
function theme_nav(string $theme): array
{
    if ($theme === 'dark') {
        return [
            'wrap' => 'bg-silver/90 border-black/10',
            'link' => 'text-black/70 hover:text-kiwi-700',
            'brand' => 'text-black',
            'btn' => 'bg-kiwi-700 text-white',
            'pixel' => 'bg-white',
        ];
    }

    return [
        'wrap' => 'bg-white/90 border-ink/8',
        'link' => 'text-ink hover:text-kiwi-600',
        'brand' => 'text-ink',
        'btn' => 'bg-kiwi-500 text-frost',
        'pixel' => 'bg-frost',
    ];
}

/** @return array<string, string> */
function theme_register(string $theme): array
{
    if ($theme === 'dark') {
        return [
            'section' => 'bg-silver-light text-black',
            'sub' => 'text-haze',
            'eyebrow' => 'text-kiwi-700',
            'field' => 'field-base border-black/20 text-black placeholder:text-haze/60 focus:border-kiwi-600',
            'label' => 'text-black',
            'dial' => 'border-black/20 text-haze',
            'btn' => 'bg-kiwi-700 text-white',
            'pixel' => 'bg-white',
            'err' => 'text-grape-700',
            'ok' => 'bg-white/50 border border-kiwi-400/40',
        ];
    }

    return [
        'section' => 'bg-white text-ink',
        'sub' => 'text-muted',
        'eyebrow' => 'text-muted',
        'field' => 'field-base border-ink/20 text-ink placeholder:text-muted/60 focus:border-kiwi-600',
        'label' => 'text-ink',
        'dial' => 'border-ink/20 text-muted',
        'btn' => 'bg-kiwi-500 text-frost',
        'pixel' => 'bg-frost',
        'err' => 'text-grape-700',
        'ok' => 'bg-beige border border-ink/10',
    ];
}
