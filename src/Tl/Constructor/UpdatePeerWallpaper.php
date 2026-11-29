<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The wallpaper » of a given peer has changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePeerWallpaper.html
 *
 * @param Type\Peer $peer The peer where the wallpaper has changed.
 * @param bool $wallpaper_overridden Whether the other user has chosen a custom wallpaper for us
 *     using
 *     [messages.setChatWallPaper](https://docs.madelineproto.xyz/API_docs/methods/messages.setChatWallPaper.html)
 *     and the `for_both` flag, see [here
 *     »](https://core.telegram.org/api/wallpapers#installing-wallpapers-in-a-specific-chat-or-channel)
 *     for more info.
 * @param Type\WallPaper|null $wallpaper The new wallpaper, if none the wallpaper was removed and
 *     the default wallpaper should be used.
 */
final readonly class UpdatePeerWallpaper implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePeerWallpaper';
    public const FLAG_TRUE = ['wallpaper_overridden'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public bool $wallpaper_overridden = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WallPaper $wallpaper = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            wallpaper_overridden: (bool) ($data['wallpaper_overridden'] ?? false),
            wallpaper: isset($data['wallpaper']) ? Hydrator::object($data['wallpaper'], \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class) : null,
        );
    }
}
