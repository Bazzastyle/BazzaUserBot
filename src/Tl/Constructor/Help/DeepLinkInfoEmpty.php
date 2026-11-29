<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Deep link info empty
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.deepLinkInfoEmpty.html
 */
final readonly class DeepLinkInfoEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\DeepLinkInfo
{
    use ConstructorTrait;

    public const TL = 'help.deepLinkInfoEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
