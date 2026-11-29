<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Shipping address
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/postAddress.html
 *
 * @param string $street_line1 First line for the address
 * @param string $street_line2 Second line for the address
 * @param string $city City
 * @param string $state State, if applicable (empty otherwise)
 * @param string $country_iso2 ISO 3166-1 alpha-2 country code
 * @param string $post_code Address post code
 */
final readonly class PostAddress implements \Bazzastyle\BazzaUserBot\Tl\Type\PostAddress
{
    use ConstructorTrait;

    public const TL = 'postAddress';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $street_line1,
        public string $street_line2,
        public string $city,
        public string $state,
        public string $country_iso2,
        public string $post_code,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            street_line1: (string) ($data['street_line1'] ?? ''),
            street_line2: (string) ($data['street_line2'] ?? ''),
            city: (string) ($data['city'] ?? ''),
            state: (string) ($data['state'] ?? ''),
            country_iso2: (string) ($data['country_iso2'] ?? ''),
            post_code: (string) ($data['post_code'] ?? ''),
        );
    }
}
