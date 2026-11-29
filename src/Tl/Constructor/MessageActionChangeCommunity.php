<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionChangeCommunity attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChangeCommunity.html
 *
 * @param int|null $community_id
 */
final readonly class MessageActionChangeCommunity implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChangeCommunity';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $community_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            community_id: isset($data['community_id']) ? (int) $data['community_id'] : null,
        );
    }
}
