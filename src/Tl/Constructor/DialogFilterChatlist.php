<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A folder imported using a chat folder deep link ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dialogFilterChatlist.html
 *
 * @param int $id ID of the folder
 * @param Type\TextWithEntities $title Name of the folder (max 12 UTF-8 chars)
 * @param list<Type\InputPeer> $pinned_peers Pinned chats,
 *     [folders](https://core.telegram.org/api/folders) can
 *     have unlimited pinned chats
 * @param list<Type\InputPeer> $include_peers Chats to include in the folder
 * @param bool $has_my_invites Whether the current user has created some [chat folder deep links
 *     »](https://core.telegram.org/api/links#chat-folder-links) to share
 *     the folder as well.
 * @param bool $title_noanimate If set, any animated emojis present in `title` should not be
 *     animated and should be instead frozen on the first frame.
 * @param string|null $emoticon Emoji to use as icon for the folder.
 * @param int|null $color A color ID for the [folder tag associated to this folder, see here
 *     »](https://core.telegram.org/api/folders#folder-tags) for more info.
 */
final readonly class DialogFilterChatlist implements \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter
{
    use ConstructorTrait;

    public const TL = 'dialogFilterChatlist';
    public const FLAG_TRUE = ['has_my_invites', 'title_noanimate'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $title,
        public array $pinned_peers,
        public array $include_peers,
        public bool $has_my_invites = false,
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
            has_my_invites: (bool) ($data['has_my_invites'] ?? false),
            title_noanimate: (bool) ($data['title_noanimate'] ?? false),
            emoticon: isset($data['emoticon']) ? (string) $data['emoticon'] : null,
            color: isset($data['color']) ? (int) $data['color'] : null,
        );
    }
}
