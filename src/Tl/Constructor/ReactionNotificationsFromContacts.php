<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Receive notifications about reactions made only by our contacts.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/reactionNotificationsFromContacts.html
 */
final readonly class ReactionNotificationsFromContacts implements \Bazzastyle\BazzaUserBot\Tl\Type\ReactionNotificationsFrom
{
    use ConstructorTrait;

    public const TL = 'reactionNotificationsFromContacts';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
