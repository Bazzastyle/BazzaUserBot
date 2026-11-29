<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Country code and phone number pattern of a specific country
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.countryCode.html
 *
 * @param string $country_code ISO country code
 * @param list<string>|null $prefixes Possible phone prefixes
 * @param list<string>|null $patterns Phone patterns: for example, `XXX XXX XXX`
 */
final readonly class CountryCode implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\CountryCode
{
    use ConstructorTrait;

    public const TL = 'help.countryCode';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $country_code,
        public ?array $prefixes = null,
        public ?array $patterns = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            country_code: (string) ($data['country_code'] ?? ''),
            prefixes: isset($data['prefixes']) ? Hydrator::deep($data['prefixes']) : null,
            patterns: isset($data['patterns']) ? Hydrator::deep($data['patterns']) : null,
        );
    }
}
