<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a suggested post ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/suggestedPost.html
 *
 * @param bool $accepted Whether the suggested post was accepted.
 * @param bool $rejected Whether the suggested post was rejected.
 * @param Type\StarsAmount|null $price Price of the suggested post.
 * @param int|null $schedule_date Scheduling date.
 */
final readonly class SuggestedPost implements \Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost
{
    use ConstructorTrait;

    public const TL = 'suggestedPost';
    public const FLAG_TRUE = ['accepted', 'rejected'];

    public function __construct(
        public bool $accepted = false,
        public bool $rejected = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $price = null,
        public ?int $schedule_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            accepted: (bool) ($data['accepted'] ?? false),
            rejected: (bool) ($data['rejected'] ?? false),
            price: isset($data['price']) ? Hydrator::object($data['price'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class) : null,
            schedule_date: isset($data['schedule_date']) ? (int) $data['schedule_date'] : null,
        );
    }
}
