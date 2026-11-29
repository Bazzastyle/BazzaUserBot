<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Top peer info hasn't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.topPeersNotModified.html
 */
final readonly class TopPeersNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\TopPeers
{
    use ConstructorTrait;

    public const TL = 'contacts.topPeersNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
