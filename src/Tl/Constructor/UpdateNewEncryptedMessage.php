<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New encrypted message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateNewEncryptedMessage.html
 *
 * @param Type\EncryptedMessage $message Message
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 */
final readonly class UpdateNewEncryptedMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateNewEncryptedMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedMessage $message,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedMessage::class),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
