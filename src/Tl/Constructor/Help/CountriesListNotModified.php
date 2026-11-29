<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The country list has not changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.countriesListNotModified.html
 */
final readonly class CountriesListNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\CountriesList
{
    use ConstructorTrait;

    public const TL = 'help.countriesListNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
