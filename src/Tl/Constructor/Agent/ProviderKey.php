<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Agent;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * agent.providerKey attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/agent.providerKey.html
 *
 * @param string $provider
 * @param string $key_last4
 * @param int $date_connected
 */
final readonly class ProviderKey implements \Bazzastyle\BazzaUserBot\Tl\Type\Agent\ProviderKey
{
    use ConstructorTrait;

    public const TL = 'agent.providerKey';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $provider,
        public string $key_last4,
        public int $date_connected,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            provider: (string) ($data['provider'] ?? ''),
            key_last4: (string) ($data['key_last4'] ?? ''),
            date_connected: (int) ($data['date_connected'] ?? 0),
        );
    }
}
