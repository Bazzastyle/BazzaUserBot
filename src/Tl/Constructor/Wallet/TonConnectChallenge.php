<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.tonConnectChallenge attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.tonConnectChallenge.html
 *
 * @param string $challenge
 * @param int $event_id
 */
final readonly class TonConnectChallenge implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectChallenge
{
    use ConstructorTrait;

    public const TL = 'wallet.tonConnectChallenge';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $challenge,
        public int $event_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            challenge: (string) ($data['challenge'] ?? ''),
            event_id: (int) ($data['event_id'] ?? 0),
        );
    }
}
