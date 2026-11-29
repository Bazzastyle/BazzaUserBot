<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The wallpaper was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeWallpaper.html
 *
 * @param Type\WallPaper $prev_value Previous wallpaper
 * @param Type\WallPaper $new_value New wallpaper
 */
final readonly class ChannelAdminLogEventActionChangeWallpaper implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeWallpaper';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper $prev_value,
        public \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: Hydrator::object($data['prev_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class),
            new_value: Hydrator::object($data['new_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class),
        );
    }
}
