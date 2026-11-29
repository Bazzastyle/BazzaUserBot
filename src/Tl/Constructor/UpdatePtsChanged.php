<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Common message box sequence PTS has changed, state has to be refetched using updates.getState
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePtsChanged.html
 */
final readonly class UpdatePtsChanged implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePtsChanged';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
