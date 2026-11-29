<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateEphemeralBotCallbackQuery attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateEphemeralBotCallbackQuery.html
 *
 * @param int $query_id
 * @param int $user_id
 * @param int $msg_id
 * @param string $data
 * @param Type\EphemeralMessage $message
 * @param Type\Peer|null $peer
 * @param int|null $chat_instance
 */
final readonly class UpdateEphemeralBotCallbackQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateEphemeralBotCallbackQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public int $user_id,
        public int $msg_id,
        public string $data,
        public \Bazzastyle\BazzaUserBot\Tl\Type\EphemeralMessage $message,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer = null,
        public ?int $chat_instance = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            msg_id: (int) ($data['msg_id'] ?? 0),
            data: (string) ($data['data'] ?? ''),
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\EphemeralMessage::class),
            peer: isset($data['peer']) ? Hydrator::object($data['peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            chat_instance: isset($data['chat_instance']) ? (int) $data['chat_instance'] : null,
        );
    }
}
