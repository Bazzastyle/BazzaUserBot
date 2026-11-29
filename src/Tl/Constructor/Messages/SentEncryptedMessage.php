<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message without file attachments sent to an encrypted file.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.sentEncryptedMessage.html
 *
 * @param int $date Date of sending
 */
final readonly class SentEncryptedMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SentEncryptedMessage
{
    use ConstructorTrait;

    public const TL = 'messages.sentEncryptedMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
        );
    }
}
