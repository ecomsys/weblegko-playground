<?php

namespace App\I18n;

/**
 * Описание одного языка Playground.
 */
final readonly class Language
{
    public function __construct(
        public string $code,
        public string $locale,
        public string $hreflang,
        public string $ogLocale,
        public string $label,
        public string $short,
    ) {}
}
