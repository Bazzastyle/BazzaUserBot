<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about successfully or unsuccessfully invited » users.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.invitedUsers.html
 *
 * @param Type\Updates $updates List of updates about successfully invited users (and eventually
 *     info about the created group)
 * @param list<Type\MissingInvitee> $missing_invitees A list of users that could not be invited,
 *     along with the reason why they couldn't be
 *     invited.
 */
final readonly class InvitedUsers implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InvitedUsers
{
    use ConstructorTrait;

    public const TL = 'messages.invitedUsers';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Updates $updates,
        public array $missing_invitees,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            updates: Hydrator::object($data['updates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class),
            missing_invitees: Hydrator::list($data['missing_invitees'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MissingInvitee::class),
        );
    }
}
