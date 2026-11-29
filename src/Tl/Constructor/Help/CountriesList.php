<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Name, ISO code, localized name and phone codes/patterns of all available countries
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.countriesList.html
 *
 * @param list<Type\Help\Country> $countries Name, ISO code, localized name and phone codes/patterns
 *     of all available countries
 * @param int $hash
 */
final readonly class CountriesList implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\CountriesList
{
    use ConstructorTrait;

    public const TL = 'help.countriesList';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $countries,
        public int $hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            countries: Hydrator::list($data['countries'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Help\Country::class),
            hash: (int) ($data['hash'] ?? 0),
        );
    }
}
