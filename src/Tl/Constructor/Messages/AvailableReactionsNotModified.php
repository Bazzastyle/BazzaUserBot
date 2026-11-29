<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No new reactions are available
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.availableReactionsNotModified.html
 */
final readonly class AvailableReactionsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AvailableReactions
{
    use ConstructorTrait;

    public const TL = 'messages.availableReactionsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
