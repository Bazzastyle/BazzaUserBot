<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * onrampProviderInfo attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/onrampProviderInfo.html
 *
 * @param string $id
 * @param string $name
 * @param list<string> $crypto_currencies
 * @param bool $supports_base_currencies
 * @param bool $supports_limits
 * @param bool $supports_quote
 */
final readonly class OnrampProviderInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\OnrampProviderInfo
{
    use ConstructorTrait;

    public const TL = 'onrampProviderInfo';
    public const FLAG_TRUE = ['supports_base_currencies', 'supports_limits', 'supports_quote'];

    public function __construct(
        public string $id,
        public string $name,
        public array $crypto_currencies,
        public bool $supports_base_currencies = false,
        public bool $supports_limits = false,
        public bool $supports_quote = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            crypto_currencies: (array) Hydrator::deep($data['crypto_currencies'] ?? []),
            supports_base_currencies: (bool) ($data['supports_base_currencies'] ?? false),
            supports_limits: (bool) ($data['supports_limits'] ?? false),
            supports_quote: (bool) ($data['supports_quote'] ?? false),
        );
    }
}
