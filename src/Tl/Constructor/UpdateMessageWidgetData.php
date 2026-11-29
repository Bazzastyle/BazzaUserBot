<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateMessageWidgetData attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateMessageWidgetData.html
 *
 * @param Type\Peer $peer
 * @param int $msg_id
 * @param int $pts
 * @param int $pts_count
 * @param string|null $public_data
 * @param int|null $public_data_hash
 * @param string|null $chat_data
 */
final readonly class UpdateMessageWidgetData implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateMessageWidgetData';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $msg_id,
        public int $pts,
        public int $pts_count,
        public ?string $public_data = null,
        public ?int $public_data_hash = null,
        public ?string $chat_data = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            public_data: isset($data['public_data']) ? (string) $data['public_data'] : null,
            public_data_hash: isset($data['public_data_hash']) ? (int) $data['public_data_hash'] : null,
            chat_data: isset($data['chat_data']) ? (string) $data['chat_data'] : null,
        );
    }
}
