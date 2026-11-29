<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Hide sent bot keyboard
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/replyKeyboardHide.html
 *
 * @param bool $selective Use this flag if you want to remove the keyboard for specific users only.
 *     Targets: 1) users that are @mentioned in the text of the Message object;
 *     2) if the bot's message is a reply (has reply_to_message_id), sender of
 *     the original message. Example: A user votes in a poll, bot returns
 *     confirmation message in reply to the vote and removes the keyboard for
 *     that user, while still showing the keyboard with poll options to users who
 *     haven't voted yet
 */
final readonly class ReplyKeyboardHide implements \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup
{
    use ConstructorTrait;

    public const TL = 'replyKeyboardHide';
    public const FLAG_TRUE = ['selective'];

    public function __construct(
        public bool $selective = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            selective: (bool) ($data['selective'] ?? false),
        );
    }
}
