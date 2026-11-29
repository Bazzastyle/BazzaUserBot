<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The channel/supergroup's picture was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangePhoto.html
 *
 * @param Type\Photo $prev_photo Previous picture
 * @param Type\Photo $new_photo New picture
 */
final readonly class ChannelAdminLogEventActionChangePhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangePhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $prev_photo,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $new_photo,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_photo: Hydrator::object($data['prev_photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            new_photo: Hydrator::object($data['new_photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
        );
    }
}
