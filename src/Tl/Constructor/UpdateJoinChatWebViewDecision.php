<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateJoinChatWebViewDecision attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateJoinChatWebViewDecision.html
 *
 * @param Type\Peer $peer
 * @param int $query_id
 * @param Type\JoinChatBotResult $result
 */
final readonly class UpdateJoinChatWebViewDecision implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateJoinChatWebViewDecision';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $query_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\JoinChatBotResult $result,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            query_id: (int) ($data['query_id'] ?? 0),
            result: Hydrator::object($data['result'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\JoinChatBotResult::class),
        );
    }
}
