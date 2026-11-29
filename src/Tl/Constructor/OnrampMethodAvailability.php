<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * onrampMethodAvailability attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/onrampMethodAvailability.html
 *
 * @param string $payment_method
 * @param bool $available
 */
final readonly class OnrampMethodAvailability implements \Bazzastyle\BazzaUserBot\Tl\Type\OnrampMethodAvailability
{
    use ConstructorTrait;

    public const TL = 'onrampMethodAvailability';
    public const FLAG_TRUE = ['available'];

    public function __construct(
        public string $payment_method,
        public bool $available = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            payment_method: (string) ($data['payment_method'] ?? ''),
            available: (bool) ($data['available'] ?? false),
        );
    }
}
