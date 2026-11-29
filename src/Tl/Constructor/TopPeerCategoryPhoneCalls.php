<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Most frequently called users
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/topPeerCategoryPhoneCalls.html
 */
final readonly class TopPeerCategoryPhoneCalls implements \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategory
{
    use ConstructorTrait;

    public const TL = 'topPeerCategoryPhoneCalls';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
