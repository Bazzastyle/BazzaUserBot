<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Force the user to send a reply
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/replyKeyboardForceReply.html
 *
 * @param bool $single_use Requests clients to hide the keyboard as soon as it's been used. The
 *     keyboard will still be available, but clients will automatically display
 *     the usual letter-keyboard in the chat – the user can press a special
 *     button in the input field to see the custom keyboard again.
 * @param bool $selective Use this parameter if you want to show the keyboard to specific users
 *     only. Targets: 1) users that are @mentioned in the text of the Message
 *     object; 2) if the bot's message is a reply (has reply_to_message_id),
 *     sender of the original message. Example: A user requests to change the
 *     bot's language, bot replies to the request with a keyboard to select the
 *     new language. Other users in the group don't see the keyboard.
 * @param string|null $placeholder The placeholder to be shown in the input field when the keyboard
 *     is active; 1-64 characters.
 */
final readonly class ReplyKeyboardForceReply implements \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup
{
    use ConstructorTrait;

    public const TL = 'replyKeyboardForceReply';
    public const FLAG_TRUE = ['single_use', 'selective'];

    public function __construct(
        public bool $single_use = false,
        public bool $selective = false,
        public ?string $placeholder = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            single_use: (bool) ($data['single_use'] ?? false),
            selective: (bool) ($data['selective'] ?? false),
            placeholder: isset($data['placeholder']) ? (string) $data['placeholder'] : null,
        );
    }
}
