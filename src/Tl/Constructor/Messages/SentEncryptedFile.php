<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message with a file enclosure sent to a protected chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.sentEncryptedFile.html
 *
 * @param int $date Sending date
 * @param Type\EncryptedFile $file Attached file
 */
final readonly class SentEncryptedFile implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SentEncryptedMessage
{
    use ConstructorTrait;

    public const TL = 'messages.sentEncryptedFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedFile $file,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            file: Hydrator::object($data['file'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedFile::class),
        );
    }
}
