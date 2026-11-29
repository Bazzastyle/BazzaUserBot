<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Name, ISO code, localized name and phone codes/patterns of a specific country
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.country.html
 *
 * @param string $iso2 ISO code of country
 * @param string $default_name Name of the country in the country's language
 * @param list<Type\Help\CountryCode> $country_codes Phone codes/patterns
 * @param bool $hidden Whether this country should not be shown in the list
 * @param string|null $name Name of the country in the user's language, if different from the
 *     original name
 */
final readonly class Country implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\Country
{
    use ConstructorTrait;

    public const TL = 'help.country';
    public const FLAG_TRUE = ['hidden'];

    public function __construct(
        public string $iso2,
        public string $default_name,
        public array $country_codes,
        public bool $hidden = false,
        public ?string $name = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            iso2: (string) ($data['iso2'] ?? ''),
            default_name: (string) ($data['default_name'] ?? ''),
            country_codes: Hydrator::list($data['country_codes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Help\CountryCode::class),
            hidden: (bool) ($data['hidden'] ?? false),
            name: isset($data['name']) ? (string) $data['name'] : null,
        );
    }
}
