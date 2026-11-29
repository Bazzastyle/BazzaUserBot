<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A suggested post » was approved or rejected.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSuggestedPostApproval.html
 *
 * @param bool $rejected Whether the suggested post was rejected.
 * @param bool $balance_too_low If set, the post was approved but the user's balance is too low to
 *     pay for the suggested post.
 * @param string|null $reject_comment If the suggested post was rejected, can optionally contain a
 *     rejection comment.
 * @param int|null $schedule_date Scheduling date.
 * @param Type\StarsAmount|null $price Price for the suggested post.
 */
final readonly class MessageActionSuggestedPostApproval implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSuggestedPostApproval';
    public const FLAG_TRUE = ['rejected', 'balance_too_low'];

    public function __construct(
        public bool $rejected = false,
        public bool $balance_too_low = false,
        public ?string $reject_comment = null,
        public ?int $schedule_date = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $price = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            rejected: (bool) ($data['rejected'] ?? false),
            balance_too_low: (bool) ($data['balance_too_low'] ?? false),
            reject_comment: isset($data['reject_comment']) ? (string) $data['reject_comment'] : null,
            schedule_date: isset($data['schedule_date']) ? (int) $data['schedule_date'] : null,
            price: isset($data['price']) ? Hydrator::object($data['price'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class) : null,
        );
    }
}
