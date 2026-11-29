<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about an ongoing giveaway.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.giveawayInfo.html
 *
 * @param int $start_date When was the giveaway started
 * @param bool $participating The current user is participating in the giveaway.
 * @param bool $preparing_results If set, the giveaway has ended and the results are being prepared.
 * @param int|null $joined_too_early_date The current user can't participate in the giveaway,
 *     because they were already a member of the channel when the
 *     giveaway started, and the `only_new_subscribers` was set
 *     when starting the giveaway.
 * @param int|null $admin_disallowed_chat_id If set, the current user can't participate in the
 *     giveaway, because they are an administrator in one of
 *     the channels (ID specified in this flag) that created
 *     the giveaway.
 * @param string|null $disallowed_country If set, the current user can't participate in this
 *     giveaway, because their phone number is from the specified
 *     disallowed country (specified as a two-letter ISO 3166-1
 *     alpha-2 country code).
 */
final readonly class GiveawayInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\GiveawayInfo
{
    use ConstructorTrait;

    public const TL = 'payments.giveawayInfo';
    public const FLAG_TRUE = ['participating', 'preparing_results'];

    public function __construct(
        public int $start_date,
        public bool $participating = false,
        public bool $preparing_results = false,
        public ?int $joined_too_early_date = null,
        public ?int $admin_disallowed_chat_id = null,
        public ?string $disallowed_country = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            start_date: (int) ($data['start_date'] ?? 0),
            participating: (bool) ($data['participating'] ?? false),
            preparing_results: (bool) ($data['preparing_results'] ?? false),
            joined_too_early_date: isset($data['joined_too_early_date']) ? (int) $data['joined_too_early_date'] : null,
            admin_disallowed_chat_id: isset($data['admin_disallowed_chat_id']) ? (int) $data['admin_disallowed_chat_id'] : null,
            disallowed_country: isset($data['disallowed_country']) ? (string) $data['disallowed_country'] : null,
        );
    }
}
