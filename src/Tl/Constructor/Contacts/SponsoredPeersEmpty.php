<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * There are no sponsored peers for this query.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.sponsoredPeersEmpty.html
 */
final readonly class SponsoredPeersEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\SponsoredPeers
{
    use ConstructorTrait;

    public const TL = 'contacts.sponsoredPeersEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
