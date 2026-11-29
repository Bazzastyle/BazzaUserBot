<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Specifies the chats that can receive Telegram Business away » and greeting » messages.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBusinessRecipients.html
 *
 * @param bool $existing_chats All existing private chats.
 * @param bool $new_chats All new private chats.
 * @param bool $contacts All private chats with contacts.
 * @param bool $non_contacts All private chats with non-contacts.
 * @param bool $exclude_selected If set, inverts the selection.
 * @param list<Type\InputUser>|null $users Only private chats with the specified users.
 */
final readonly class InputBusinessRecipients implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessRecipients
{
    use ConstructorTrait;

    public const TL = 'inputBusinessRecipients';
    public const FLAG_TRUE = ['existing_chats', 'new_chats', 'contacts', 'non_contacts', 'exclude_selected'];

    public function __construct(
        public bool $existing_chats = false,
        public bool $new_chats = false,
        public bool $contacts = false,
        public bool $non_contacts = false,
        public bool $exclude_selected = false,
        public ?array $users = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            existing_chats: (bool) ($data['existing_chats'] ?? false),
            new_chats: (bool) ($data['new_chats'] ?? false),
            contacts: (bool) ($data['contacts'] ?? false),
            non_contacts: (bool) ($data['non_contacts'] ?? false),
            exclude_selected: (bool) ($data['exclude_selected'] ?? false),
            users: isset($data['users']) ? Hydrator::list($data['users'], \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class) : null,
        );
    }
}
