<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Specifies the private chats that a connected business bot » may interact with.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBusinessBotRecipients.html
 *
 * @param bool $existing_chats Selects all existing private chats.
 * @param bool $new_chats Selects all new private chats.
 * @param bool $contacts Selects all private chats with contacts.
 * @param bool $non_contacts Selects all private chats with non-contacts.
 * @param bool $exclude_selected If set, then all private chats *except* the ones selected by
 *     `existing_chats`, `new_chats`, `contacts`, `non_contacts` and
 *     `users` are chosen. Note that if this flag is set, any values
 *     passed in `exclude_users` will be merged and moved into `users` by
 *     the server.
 * @param list<Type\InputUser>|null $users Explicitly selected private chats.
 * @param list<Type\InputUser>|null $exclude_users Identifiers of private chats that are always
 *     excluded.
 */
final readonly class InputBusinessBotRecipients implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessBotRecipients
{
    use ConstructorTrait;

    public const TL = 'inputBusinessBotRecipients';
    public const FLAG_TRUE = ['existing_chats', 'new_chats', 'contacts', 'non_contacts', 'exclude_selected'];

    public function __construct(
        public bool $existing_chats = false,
        public bool $new_chats = false,
        public bool $contacts = false,
        public bool $non_contacts = false,
        public bool $exclude_selected = false,
        public ?array $users = null,
        public ?array $exclude_users = null,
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
            exclude_users: isset($data['exclude_users']) ? Hydrator::list($data['exclude_users'], \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class) : null,
        );
    }
}
