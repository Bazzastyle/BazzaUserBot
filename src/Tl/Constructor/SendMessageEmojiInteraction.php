<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * User has clicked on an animated emoji triggering a reaction, click here for more info ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sendMessageEmojiInteraction.html
 *
 * @param string $emoticon Emoji
 * @param int $msg_id Message ID of the animated emoji that was clicked
 * @param Type\DataJSON $interaction A JSON object with interaction info, [click here for more info
 *     »](https://core.telegram.org/api/animated-emojis#emoji-reactions)
 */
final readonly class SendMessageEmojiInteraction implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'sendMessageEmojiInteraction';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $emoticon,
        public int $msg_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $interaction,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            emoticon: (string) ($data['emoticon'] ?? ''),
            msg_id: (int) ($data['msg_id'] ?? 0),
            interaction: Hydrator::object($data['interaction'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
        );
    }
}
