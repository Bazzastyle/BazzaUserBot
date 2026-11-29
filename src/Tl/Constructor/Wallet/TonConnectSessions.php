<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.tonConnectSessions attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.tonConnectSessions.html
 *
 * @param list<Type\TonConnectSession> $sessions
 */
final readonly class TonConnectSessions implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectSessions
{
    use ConstructorTrait;

    public const TL = 'wallet.tonConnectSessions';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $sessions,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sessions: Hydrator::list($data['sessions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectSession::class),
        );
    }
}
