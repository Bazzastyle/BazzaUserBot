<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionChangeCreator attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChangeCreator.html
 *
 * @param int $new_creator_id
 */
final readonly class MessageActionChangeCreator implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChangeCreator';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $new_creator_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            new_creator_id: (int) ($data['new_creator_id'] ?? 0),
        );
    }
}
