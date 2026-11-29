<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates a peer that can be used to send messages
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sendAsPeer.html
 *
 * @param Type\Peer $peer Peer
 * @param bool $premium_required Whether a Telegram Premium account is required to send messages as
 *     this peer
 */
final readonly class SendAsPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\SendAsPeer
{
    use ConstructorTrait;

    public const TL = 'sendAsPeer';
    public const FLAG_TRUE = ['premium_required'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public bool $premium_required = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            premium_required: (bool) ($data['premium_required'] ?? false),
        );
    }
}
