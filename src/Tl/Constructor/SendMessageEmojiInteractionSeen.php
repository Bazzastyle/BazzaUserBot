<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * User is watching an animated emoji reaction triggered by another user, click here for more info
 *     ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sendMessageEmojiInteractionSeen.html
 *
 * @param string $emoticon Emoji
 */
final readonly class SendMessageEmojiInteractionSeen implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'sendMessageEmojiInteractionSeen';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $emoticon,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            emoticon: (string) ($data['emoticon'] ?? ''),
        );
    }
}
