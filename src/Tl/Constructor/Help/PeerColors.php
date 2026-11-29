<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about multiple color palettes ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.peerColors.html
 *
 * @param int $hash
 * @param list<Type\Help\PeerColorOption> $colors Usable [color
 *     palettes](https://core.telegram.org/api/colors).
 */
final readonly class PeerColors implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColors
{
    use ConstructorTrait;

    public const TL = 'help.peerColors';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $colors,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            colors: Hydrator::list($data['colors'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColorOption::class),
        );
    }
}
