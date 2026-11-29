<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a list of gifts.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.savedStarGifts.html
 *
 * @param int $count Total number of results (can be less than the returned `gifts`, in which case
 *     `next_offset` will be set).
 * @param list<Type\SavedStarGift> $gifts Gifts
 * @param list<Type\Chat> $chats Channels mentioned in `gifts`
 * @param list<Type\User> $users Users mentioned in `gifts`
 * @param bool|null $chat_notifications_enabled Ternary value: can be not set, set&amp;true,
 *     set&amp;false. Can only be set for channels we own:
 *     the value indicates whether we [enabled gift
 *     notifications](https://core.telegram.org/api/gifts#notifications-for-received-channel-gifts)
 *     for this channel.
 * @param string|null $next_offset Offset to pass to
 *     [payments.getSavedStarGifts](https://docs.madelineproto.xyz/API_docs/methods/payments.getSavedStarGifts.html)
 *     to fetch the next page of results.
 */
final readonly class SavedStarGifts implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedStarGifts
{
    use ConstructorTrait;

    public const TL = 'payments.savedStarGifts';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $gifts,
        public array $chats,
        public array $users,
        public ?bool $chat_notifications_enabled = null,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            gifts: Hydrator::list($data['gifts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SavedStarGift::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            chat_notifications_enabled: isset($data['chat_notifications_enabled']) ? (bool) $data['chat_notifications_enabled'] : null,
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
