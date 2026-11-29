<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * recentStory attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/recentStory.html
 *
 * @param bool $live
 * @param int|null $max_id
 */
final readonly class RecentStory implements \Bazzastyle\BazzaUserBot\Tl\Type\RecentStory
{
    use ConstructorTrait;

    public const TL = 'recentStory';
    public const FLAG_TRUE = ['live'];

    public function __construct(
        public bool $live = false,
        public ?int $max_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            live: (bool) ($data['live'] ?? false),
            max_id: isset($data['max_id']) ? (int) $data['max_id'] : null,
        );
    }
}
