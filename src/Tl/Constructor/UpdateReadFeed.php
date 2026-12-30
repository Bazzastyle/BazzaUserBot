<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateReadFeed attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadFeed.html
 *
 * @param int $filter_id
 * @param Type\FeedPosition $max_position
 * @param int|null $unread_count
 * @param int|null $unread_muted_count
 */
final readonly class UpdateReadFeed implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadFeed';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $filter_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition $max_position,
        public ?int $unread_count = null,
        public ?int $unread_muted_count = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filter_id: (int) ($data['filter_id'] ?? 0),
            max_position: Hydrator::object($data['max_position'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition::class),
            unread_count: isset($data['unread_count']) ? (int) $data['unread_count'] : null,
            unread_muted_count: isset($data['unread_muted_count']) ? (int) $data['unread_muted_count'] : null,
        );
    }
}
