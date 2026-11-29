<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Often-opened groups and supergroups
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/topPeerCategoryGroups.html
 */
final readonly class TopPeerCategoryGroups implements \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategory
{
    use ConstructorTrait;

    public const TL = 'topPeerCategoryGroups';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
