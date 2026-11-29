<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Password configuration not modified
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.passportConfigNotModified.html
 */
final readonly class PassportConfigNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\PassportConfig
{
    use ConstructorTrait;

    public const TL = 'help.passportConfigNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
