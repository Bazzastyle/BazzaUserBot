<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No updates are available for the application.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.noAppUpdate.html
 */
final readonly class NoAppUpdate implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\AppUpdate
{
    use ConstructorTrait;

    public const TL = 'help.noAppUpdate';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
