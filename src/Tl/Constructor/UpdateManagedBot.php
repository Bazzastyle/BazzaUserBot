<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateManagedBot attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateManagedBot.html
 *
 * @param int $user_id
 * @param int $bot_id
 * @param int $qts
 */
final readonly class UpdateManagedBot implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateManagedBot';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $bot_id,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            bot_id: (int) ($data['bot_id'] ?? 0),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
