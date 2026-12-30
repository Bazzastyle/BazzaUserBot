<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * simBindPromptPermission attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/simBindPromptPermission.html
 */
final readonly class SimBindPromptPermission implements \Bazzastyle\BazzaUserBot\Tl\Type\SimBindPrompt
{
    use ConstructorTrait;

    public const TL = 'simBindPromptPermission';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
