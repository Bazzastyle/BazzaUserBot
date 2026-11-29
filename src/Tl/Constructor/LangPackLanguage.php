<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Identifies a localization pack
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/langPackLanguage.html
 *
 * @param string $name Language name
 * @param string $native_name Language name in the language itself
 * @param string $lang_code Language code (pack identifier)
 * @param string $plural_code A language code to be used to apply plural forms. See
 *     [https://www.unicode.org/cldr/charts/latest/supplemental/language_plural_rules.html](https://www.unicode.org/cldr/charts/latest/supplemental/language_plural_rules.html)
 *     for more info
 * @param int $strings_count Total number of non-deleted strings from the language pack
 * @param int $translated_count Total number of translated strings from the language pack
 * @param string $translations_url Link to language translation interface; empty for custom local
 *     language packs
 * @param bool $official Whether the language pack is official
 * @param bool $rtl Is this a localization pack for an RTL language
 * @param bool $beta Is this a beta localization pack?
 * @param string|null $base_lang_code Identifier of a base language pack; may be empty. If a string
 *     is missed in the language pack, then it should be fetched from
 *     base language pack. Unsupported in custom language packs
 */
final readonly class LangPackLanguage implements \Bazzastyle\BazzaUserBot\Tl\Type\LangPackLanguage
{
    use ConstructorTrait;

    public const TL = 'langPackLanguage';
    public const FLAG_TRUE = ['official', 'rtl', 'beta'];

    public function __construct(
        public string $name,
        public string $native_name,
        public string $lang_code,
        public string $plural_code,
        public int $strings_count,
        public int $translated_count,
        public string $translations_url,
        public bool $official = false,
        public bool $rtl = false,
        public bool $beta = false,
        public ?string $base_lang_code = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            native_name: (string) ($data['native_name'] ?? ''),
            lang_code: (string) ($data['lang_code'] ?? ''),
            plural_code: (string) ($data['plural_code'] ?? ''),
            strings_count: (int) ($data['strings_count'] ?? 0),
            translated_count: (int) ($data['translated_count'] ?? 0),
            translations_url: (string) ($data['translations_url'] ?? ''),
            official: (bool) ($data['official'] ?? false),
            rtl: (bool) ($data['rtl'] ?? false),
            beta: (bool) ($data['beta'] ?? false),
            base_lang_code: isset($data['base_lang_code']) ? (string) $data['base_lang_code'] : null,
        );
    }
}
