<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * buttonTypeRequestPeer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/buttonTypeRequestPeer.html
 *
 * @param int $button_id
 * @param Type\RequestPeerType $peer_type
 * @param int $max_quantity
 */
final readonly class ButtonTypeRequestPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\ButtonType
{
    use ConstructorTrait;

    public const TL = 'buttonTypeRequestPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $button_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\RequestPeerType $peer_type,
        public int $max_quantity,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            button_id: (int) ($data['button_id'] ?? 0),
            peer_type: Hydrator::object($data['peer_type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RequestPeerType::class),
            max_quantity: (int) ($data['max_quantity'] ?? 0),
        );
    }
}
