<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The stickerset was installed successfully
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.stickerSetInstallResultSuccess.html
 */
final readonly class StickerSetInstallResultSuccess implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSetInstallResult
{
    use ConstructorTrait;

    public const TL = 'messages.stickerSetInstallResultSuccess';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
