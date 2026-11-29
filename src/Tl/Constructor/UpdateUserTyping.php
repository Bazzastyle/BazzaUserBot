<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user is preparing a message; typing, recording, uploading, etc. This update is valid for 6
 *     seconds. If no further updates of this kind are received after 6 seconds, it should be considered
 *     that the user stopped doing whatever they were doing
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateUserTyping.html
 *
 * @param int $user_id User id
 * @param Type\SendMessageAction $action Action type
 * @param int|null $top_msg_id
 */
final readonly class UpdateUserTyping implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateUserTyping';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction $action,
        public ?int $top_msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            action: Hydrator::object($data['action'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction::class),
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
        );
    }
}
