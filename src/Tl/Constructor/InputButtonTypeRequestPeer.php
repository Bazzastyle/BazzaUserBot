<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputButtonTypeRequestPeer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputButtonTypeRequestPeer.html
 *
 * @param int $button_id
 * @param Type\RequestPeerType $peer_type
 * @param int $max_quantity
 * @param bool $name_requested
 * @param bool $username_requested
 * @param bool $photo_requested
 */
final readonly class InputButtonTypeRequestPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\ButtonType
{
    use ConstructorTrait;

    public const TL = 'inputButtonTypeRequestPeer';
    public const FLAG_TRUE = ['name_requested', 'username_requested', 'photo_requested'];

    public function __construct(
        public int $button_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\RequestPeerType $peer_type,
        public int $max_quantity,
        public bool $name_requested = false,
        public bool $username_requested = false,
        public bool $photo_requested = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            button_id: (int) ($data['button_id'] ?? 0),
            peer_type: Hydrator::object($data['peer_type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RequestPeerType::class),
            max_quantity: (int) ($data['max_quantity'] ?? 0),
            name_requested: (bool) ($data['name_requested'] ?? false),
            username_requested: (bool) ($data['username_requested'] ?? false),
            photo_requested: (bool) ($data['photo_requested'] ?? false),
        );
    }
}
