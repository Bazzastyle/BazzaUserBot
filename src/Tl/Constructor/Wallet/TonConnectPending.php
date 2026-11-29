<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.tonConnectPending attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.tonConnectPending.html
 *
 * @param Type\TonConnectSession $session
 * @param list<Type\TonConnectRequest> $requests
 */
final readonly class TonConnectPending implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectPending
{
    use ConstructorTrait;

    public const TL = 'wallet.tonConnectPending';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectSession $session,
        public array $requests,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            session: Hydrator::object($data['session'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectSession::class),
            requests: Hydrator::list($data['requests'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectRequest::class),
        );
    }
}
