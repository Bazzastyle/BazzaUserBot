<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A peer
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputDialogPeer.html
 *
 * @param Type\InputPeer $peer Peer
 */
final readonly class InputDialogPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\InputDialogPeer
{
    use ConstructorTrait;

    public const TL = 'inputDialogPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
        );
    }
}
