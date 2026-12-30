<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Fragment;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * fragment.assignUsernameResultAssigned attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/fragment.assignUsernameResultAssigned.html
 */
final readonly class AssignUsernameResultAssigned implements \Bazzastyle\BazzaUserBot\Tl\Type\Fragment\AssignUsernameResult
{
    use ConstructorTrait;

    public const TL = 'fragment.assignUsernameResultAssigned';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
