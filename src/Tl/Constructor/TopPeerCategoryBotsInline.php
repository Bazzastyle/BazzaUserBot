<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Most used inline bots
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/topPeerCategoryBotsInline.html
 */
final readonly class TopPeerCategoryBotsInline implements \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategory
{
    use ConstructorTrait;

    public const TL = 'topPeerCategoryBotsInline';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
