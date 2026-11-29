<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Creates an encrypted chat.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputEncryptedChat.html
 *
 * @param int $chat_id Chat ID
 * @param int $access_hash Checking sum from constructor
 *     [encryptedChat](https://docs.madelineproto.xyz/API_docs/constructors/encryptedChat.html),
 *     [encryptedChatWaiting](https://docs.madelineproto.xyz/API_docs/constructors/encryptedChatWaiting.html)
 *     or
 *     [encryptedChatRequested](https://docs.madelineproto.xyz/API_docs/constructors/encryptedChatRequested.html)
 */
final readonly class InputEncryptedChat implements \Bazzastyle\BazzaUserBot\Tl\Type\InputEncryptedChat
{
    use ConstructorTrait;

    public const TL = 'inputEncryptedChat';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
