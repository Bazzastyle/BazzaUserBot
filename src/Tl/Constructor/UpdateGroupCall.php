<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new groupcall was started
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateGroupCall.html
 *
 * @param Type\GroupCall $call Info about the group call or livestream
 * @param bool $live_story
 * @param Type\Peer|null $peer
 */
final readonly class UpdateGroupCall implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateGroupCall';
    public const FLAG_TRUE = ['live_story'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\GroupCall $call,
        public bool $live_story = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GroupCall::class),
            live_story: (bool) ($data['live_story'] ?? false),
            peer: isset($data['peer']) ? Hydrator::object($data['peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
