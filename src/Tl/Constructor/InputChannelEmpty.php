<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the absence of a channel
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputChannelEmpty.html
 */
final readonly class InputChannelEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\InputChannel
{
    use ConstructorTrait;

    public const TL = 'inputChannelEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
