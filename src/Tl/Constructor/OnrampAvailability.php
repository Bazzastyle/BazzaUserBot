<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * onrampAvailability attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/onrampAvailability.html
 *
 * @param string $country_code
 * @param list<Type\OnrampMethodAvailability> $methods
 * @param bool $allowed
 * @param bool $buy_allowed
 * @param string|null $state
 */
final readonly class OnrampAvailability implements \Bazzastyle\BazzaUserBot\Tl\Type\OnrampAvailability
{
    use ConstructorTrait;

    public const TL = 'onrampAvailability';
    public const FLAG_TRUE = ['allowed', 'buy_allowed'];

    public function __construct(
        public string $country_code,
        public array $methods,
        public bool $allowed = false,
        public bool $buy_allowed = false,
        public ?string $state = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            country_code: (string) ($data['country_code'] ?? ''),
            methods: Hydrator::list($data['methods'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\OnrampMethodAvailability::class),
            allowed: (bool) ($data['allowed'] ?? false),
            buy_allowed: (bool) ($data['buy_allowed'] ?? false),
            state: isset($data['state']) ? (string) $data['state'] : null,
        );
    }
}
