<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about why a specific user could not be invited ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/missingInvitee.html
 *
 * @param int $user_id ID of the user. If neither of the flags below are set, we could not add the
 *     user because of their privacy settings, and we can create and directly share
 *     an [invite link](https://core.telegram.org/api/invites#invite-links) with
 *     them using a normal message, instead.
 * @param bool $premium_would_allow_invite If set, we could not add the user *only because* the
 *     current account needs to purchase a [Telegram
 *     Premium](https://core.telegram.org/api/premium)
 *     subscription to complete the operation.
 * @param bool $premium_required_for_pm If set, we could not add the user because of their privacy
 *     settings, and additionally, the current account needs to
 *     purchase a [Telegram
 *     Premium](https://core.telegram.org/api/premium) subscription
 *     to directly share an invite link with the user via a private
 *     message.
 */
final readonly class MissingInvitee implements \Bazzastyle\BazzaUserBot\Tl\Type\MissingInvitee
{
    use ConstructorTrait;

    public const TL = 'missingInvitee';
    public const FLAG_TRUE = ['premium_would_allow_invite', 'premium_required_for_pm'];

    public function __construct(
        public int $user_id,
        public bool $premium_would_allow_invite = false,
        public bool $premium_required_for_pm = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            premium_would_allow_invite: (bool) ($data['premium_would_allow_invite'] ?? false),
            premium_required_for_pm: (bool) ($data['premium_required_for_pm'] ?? false),
        );
    }
}
