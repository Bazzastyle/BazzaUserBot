<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Users we've chatted most frequently with
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/topPeerCategoryCorrespondents.html
 */
final readonly class TopPeerCategoryCorrespondents implements \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategory
{
    use ConstructorTrait;

    public const TL = 'topPeerCategoryCorrespondents';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
