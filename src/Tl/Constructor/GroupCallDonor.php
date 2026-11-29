<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * groupCallDonor attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/groupCallDonor.html
 *
 * @param int $stars
 * @param bool $top
 * @param bool $my
 * @param Type\Peer|null $peer_id
 */
final readonly class GroupCallDonor implements \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallDonor
{
    use ConstructorTrait;

    public const TL = 'groupCallDonor';
    public const FLAG_TRUE = ['top', 'my'];

    public function __construct(
        public int $stars,
        public bool $top = false,
        public bool $my = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars: (int) ($data['stars'] ?? 0),
            top: (bool) ($data['top'] ?? false),
            my: (bool) ($data['my'] ?? false),
            peer_id: isset($data['peer_id']) ? Hydrator::object($data['peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
