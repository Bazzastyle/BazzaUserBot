<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of IDs of songs (document.ids) currently pinned on our profile hasn't changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.savedMusicIdsNotModified.html
 */
final readonly class SavedMusicIdsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedMusicIds
{
    use ConstructorTrait;

    public const TL = 'account.savedMusicIdsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
