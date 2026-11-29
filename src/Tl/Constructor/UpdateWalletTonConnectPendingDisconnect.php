<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateWalletTonConnectPendingDisconnect attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateWalletTonConnectPendingDisconnect.html
 *
 * @param list<int> $session_ids
 */
final readonly class UpdateWalletTonConnectPendingDisconnect implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateWalletTonConnectPendingDisconnect';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $session_ids,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            session_ids: (array) Hydrator::deep($data['session_ids'] ?? []),
        );
    }
}
