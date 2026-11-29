<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The supergroup's stickerset was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeStickerSet.html
 *
 * @param Type\InputStickerSet $prev_stickerset Previous stickerset
 * @param Type\InputStickerSet $new_stickerset New stickerset
 */
final readonly class ChannelAdminLogEventActionChangeStickerSet implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeStickerSet';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet $prev_stickerset,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet $new_stickerset,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_stickerset: Hydrator::object($data['prev_stickerset'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet::class),
            new_stickerset: Hydrator::object($data['new_stickerset'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet::class),
        );
    }
}
