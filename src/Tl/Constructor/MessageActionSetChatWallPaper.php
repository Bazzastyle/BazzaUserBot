<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The wallpaper » of the current chat was changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSetChatWallPaper.html
 *
 * @param Type\WallPaper $wallpaper New [wallpaper](https://core.telegram.org/api/wallpapers)
 * @param bool $same If set, indicates the user applied a [wallpaper
 *     »](https://core.telegram.org/api/wallpapers) previously sent by the other user
 *     in a
 *     [messageActionSetChatWallPaper](https://docs.madelineproto.xyz/API_docs/constructors/messageActionSetChatWallPaper.html)
 *     message.
 * @param bool $for_both If set, indicates the wallpaper was forcefully applied for both sides,
 *     without explicit confirmation from the other side. If the message is
 *     incoming, and we did not like the new wallpaper the other user has chosen
 *     for us, we can re-set our previous wallpaper just on our side, by invoking
 *     [messages.setChatWallPaper](https://docs.madelineproto.xyz/API_docs/methods/messages.setChatWallPaper.html),
 *     providing only the `revert` flag (and obviously the `peer` parameter).
 */
final readonly class MessageActionSetChatWallPaper implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSetChatWallPaper';
    public const FLAG_TRUE = ['same', 'for_both'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper $wallpaper,
        public bool $same = false,
        public bool $for_both = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            wallpaper: Hydrator::object($data['wallpaper'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class),
            same: (bool) ($data['same'] ?? false),
            for_both: (bool) ($data['for_both'] ?? false),
        );
    }
}
