<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Changes to the app's localization pack
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/langPackDifference.html
 *
 * @param string $lang_code Language code
 * @param int $from_version Previous version number
 * @param int $version New version number
 * @param list<Type\LangPackString> $strings Localized strings
 */
final readonly class LangPackDifference implements \Bazzastyle\BazzaUserBot\Tl\Type\LangPackDifference
{
    use ConstructorTrait;

    public const TL = 'langPackDifference';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $lang_code,
        public int $from_version,
        public int $version,
        public array $strings,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            lang_code: (string) ($data['lang_code'] ?? ''),
            from_version: (int) ($data['from_version'] ?? 0),
            version: (int) ($data['version'] ?? 0),
            strings: Hydrator::list($data['strings'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\LangPackString::class),
        );
    }
}
