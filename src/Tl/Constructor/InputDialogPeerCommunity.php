<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputDialogPeerCommunity attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputDialogPeerCommunity.html
 *
 * @param Type\InputChannel $community
 */
final readonly class InputDialogPeerCommunity implements \Bazzastyle\BazzaUserBot\Tl\Type\InputDialogPeer
{
    use ConstructorTrait;

    public const TL = 'inputDialogPeerCommunity';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputChannel $community,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            community: Hydrator::object($data['community'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputChannel::class),
        );
    }
}
