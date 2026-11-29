<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The stickerset was installed, but since there are too many stickersets some were archived
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.stickerSetInstallResultArchive.html
 *
 * @param list<Type\StickerSetCovered> $sets Archived stickersets
 */
final readonly class StickerSetInstallResultArchive implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSetInstallResult
{
    use ConstructorTrait;

    public const TL = 'messages.stickerSetInstallResultArchive';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $sets,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sets: Hydrator::list($data['sets'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered::class),
        );
    }
}
