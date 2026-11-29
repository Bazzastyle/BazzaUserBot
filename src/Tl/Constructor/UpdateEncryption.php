<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Change of state in an encrypted chat.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateEncryption.html
 *
 * @param Type\EncryptedChat $chat Encrypted chat
 * @param int $date Date of change
 */
final readonly class UpdateEncryption implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateEncryption';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat $chat,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat: Hydrator::object($data['chat'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat::class),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
