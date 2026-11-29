<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Dialog filter AKA folder
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dialogFilter.html
 *
 * @param int $id [Folder](https://core.telegram.org/api/folders) ID
 * @param Type\TextWithEntities $title [Folder](https://core.telegram.org/api/folders) name (max 12
 *     UTF-8 chars)
 * @param list<Type\InputPeer> $pinned_peers Pinned chats,
 *     [folders](https://core.telegram.org/api/folders) can
 *     have unlimited pinned chats
 * @param list<Type\InputPeer> $include_peers Include the following chats in this
 *     [folder](https://core.telegram.org/api/folders)
 * @param list<Type\InputPeer> $exclude_peers Exclude the following chats from this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $contacts Whether to include all contacts in this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $non_contacts Whether to include all non-contacts in this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $groups Whether to include all groups in this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $broadcasts Whether to include all channels in this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $bots Whether to include all bots in this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $exclude_muted Whether to exclude muted chats from this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $exclude_read Whether to exclude read chats from this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $exclude_archived Whether to exclude archived chats from this
 *     [folder](https://core.telegram.org/api/folders)
 * @param bool $title_noanimate If set, any animated emojis present in `title` should not be
 *     animated and should be instead frozen on the first frame.
 * @param string|null $emoticon Emoji to use as icon for the folder.
 * @param int|null $color A color ID for the [folder tag associated to this folder, see here
 *     »](https://core.telegram.org/api/folders#folder-tags) for more info.
 */
final readonly class DialogFilter implements \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter
{
    use ConstructorTrait;

    public const TL = 'dialogFilter';
    public const FLAG_TRUE = ['contacts', 'non_contacts', 'groups', 'broadcasts', 'bots', 'exclude_muted', 'exclude_read', 'exclude_archived', 'title_noanimate'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $title,
        public array $pinned_peers,
        public array $include_peers,
        public array $exclude_peers,
        public bool $contacts = false,
        public bool $non_contacts = false,
        public bool $groups = false,
        public bool $broadcasts = false,
        public bool $bots = false,
        public bool $exclude_muted = false,
        public bool $exclude_read = false,
        public bool $exclude_archived = false,
        public bool $title_noanimate = false,
        public ?string $emoticon = null,
        public ?int $color = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: Hydrator::object($data['title'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            pinned_peers: Hydrator::list($data['pinned_peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            include_peers: Hydrator::list($data['include_peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            exclude_peers: Hydrator::list($data['exclude_peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            contacts: (bool) ($data['contacts'] ?? false),
            non_contacts: (bool) ($data['non_contacts'] ?? false),
            groups: (bool) ($data['groups'] ?? false),
            broadcasts: (bool) ($data['broadcasts'] ?? false),
            bots: (bool) ($data['bots'] ?? false),
            exclude_muted: (bool) ($data['exclude_muted'] ?? false),
            exclude_read: (bool) ($data['exclude_read'] ?? false),
            exclude_archived: (bool) ($data['exclude_archived'] ?? false),
            title_noanimate: (bool) ($data['title_noanimate'] ?? false),
            emoticon: isset($data['emoticon']) ? (string) $data['emoticon'] : null,
            color: isset($data['color']) ? (int) $data['color'] : null,
        );
    }
}
