<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No sponsored messages are available.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.sponsoredMessagesEmpty.html
 */
final readonly class SponsoredMessagesEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SponsoredMessages
{
    use ConstructorTrait;

    public const TL = 'messages.sponsoredMessagesEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
