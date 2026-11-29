<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new message was added to a quick reply shortcut ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateQuickReplyMessage.html
 *
 * @param Type\Message $message The message that was added (the
 *     [message](https://docs.madelineproto.xyz/API_docs/constructors/message.html).`quick_reply_shortcut_id`
 *     field will contain the shortcut ID).
 */
final readonly class UpdateQuickReplyMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateQuickReplyMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
        );
    }
}
