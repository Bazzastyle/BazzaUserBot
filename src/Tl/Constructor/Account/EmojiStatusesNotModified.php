<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The server-side list of emoji statuses hasn't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.emojiStatusesNotModified.html
 */
final readonly class EmojiStatusesNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses
{
    use ConstructorTrait;

    public const TL = 'account.emojiStatusesNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
