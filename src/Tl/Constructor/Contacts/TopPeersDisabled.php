<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Top peers disabled
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.topPeersDisabled.html
 */
final readonly class TopPeersDisabled implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\TopPeers
{
    use ConstructorTrait;

    public const TL = 'contacts.topPeersDisabled';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
