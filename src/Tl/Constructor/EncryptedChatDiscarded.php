<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Discarded or deleted chat.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/encryptedChatDiscarded.html
 *
 * @param int $id Chat ID
 * @param bool $history_deleted Whether both users of this secret chat should also remove all of its
 *     messages
 */
final readonly class EncryptedChatDiscarded implements \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat
{
    use ConstructorTrait;

    public const TL = 'encryptedChatDiscarded';
    public const FLAG_TRUE = ['history_deleted'];

    public function __construct(
        public int $id,
        public bool $history_deleted = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            history_deleted: (bool) ($data['history_deleted'] ?? false),
        );
    }
}
