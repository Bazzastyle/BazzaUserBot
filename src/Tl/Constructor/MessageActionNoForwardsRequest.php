<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionNoForwardsRequest attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionNoForwardsRequest.html
 *
 * @param bool $prev_value
 * @param bool $new_value
 * @param bool $expired
 */
final readonly class MessageActionNoForwardsRequest implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionNoForwardsRequest';
    public const FLAG_TRUE = ['expired'];

    public function __construct(
        public bool $prev_value,
        public bool $new_value,
        public bool $expired = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: (bool) ($data['prev_value'] ?? false),
            new_value: (bool) ($data['new_value'] ?? false),
            expired: (bool) ($data['expired'] ?? false),
        );
    }
}
