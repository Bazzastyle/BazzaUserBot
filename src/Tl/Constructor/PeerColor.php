<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a color palette ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/peerColor.html
 *
 * @param int|null $color [Color palette ID, see here »](https://core.telegram.org/api/colors) for
 *     more info; if not set, the default palette should be used.
 * @param int|null $background_emoji_id Optional [custom emoji
 *     ID](https://core.telegram.org/api/custom-emoji) used to
 *     generate the pattern.
 */
final readonly class PeerColor implements \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor
{
    use ConstructorTrait;

    public const TL = 'peerColor';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $color = null,
        public ?int $background_emoji_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            color: isset($data['color']) ? (int) $data['color'] : null,
            background_emoji_id: isset($data['background_emoji_id']) ? (int) $data['background_emoji_id'] : null,
        );
    }
}
