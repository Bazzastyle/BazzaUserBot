<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateWalletTonConnectSession attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateWalletTonConnectSession.html
 *
 * @param Type\TonConnectSession $session
 */
final readonly class UpdateWalletTonConnectSession implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateWalletTonConnectSession';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectSession $session,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            session: Hydrator::object($data['session'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectSession::class),
        );
    }
}
