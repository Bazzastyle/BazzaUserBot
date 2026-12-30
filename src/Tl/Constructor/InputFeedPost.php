<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputFeedPost attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputFeedPost.html
 *
 * @param Type\InputPeer $peer
 * @param int $msg_id
 */
final readonly class InputFeedPost implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFeedPost
{
    use ConstructorTrait;

    public const TL = 'inputFeedPost';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $msg_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
        );
    }
}
