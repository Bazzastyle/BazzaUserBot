<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Chatlists;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a chat folder deep link ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatlists.chatlistInvite.html
 *
 * @param Type\TextWithEntities $title Name of the link
 * @param list<Type\Peer> $peers Supergroups and channels to join
 * @param list<Type\Chat> $chats Related chat information
 * @param list<Type\User> $users Related user information
 * @param bool $title_noanimate If set, any animated emojis present in `title` should not be
 *     animated and should be instead frozen on the first frame.
 * @param string|null $emoticon Emoji to use as icon for the folder.
 */
final readonly class ChatlistInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ChatlistInvite
{
    use ConstructorTrait;

    public const TL = 'chatlists.chatlistInvite';
    public const FLAG_TRUE = ['title_noanimate'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $title,
        public array $peers,
        public array $chats,
        public array $users,
        public bool $title_noanimate = false,
        public ?string $emoticon = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: Hydrator::object($data['title'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            title_noanimate: (bool) ($data['title_noanimate'] ?? false),
            emoticon: isset($data['emoticon']) ? (string) $data['emoticon'] : null,
        );
    }
}
