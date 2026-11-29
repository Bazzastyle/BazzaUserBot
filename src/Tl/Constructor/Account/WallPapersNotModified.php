<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No new wallpapers were found
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.wallPapersNotModified.html
 */
final readonly class WallPapersNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\WallPapers
{
    use ConstructorTrait;

    public const TL = 'account.wallPapersNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
