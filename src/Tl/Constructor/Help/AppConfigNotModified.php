<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The client configuration parameters haven't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.appConfigNotModified.html
 */
final readonly class AppConfigNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\AppConfig
{
    use ConstructorTrait;

    public const TL = 'help.appConfigNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
