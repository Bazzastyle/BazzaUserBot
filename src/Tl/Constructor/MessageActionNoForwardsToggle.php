<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionNoForwardsToggle attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionNoForwardsToggle.html
 *
 * @param bool $prev_value
 * @param bool $new_value
 */
final readonly class MessageActionNoForwardsToggle implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionNoForwardsToggle';
    public const FLAG_TRUE = [];

    public function __construct(
        public bool $prev_value,
        public bool $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: (bool) ($data['prev_value'] ?? false),
            new_value: (bool) ($data['new_value'] ?? false),
        );
    }
}
