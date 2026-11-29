<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the rights of a normal user in a supergroup/channel/chat. In this case, the flags are
 *     inverted: if set, a flag does not allow a user to do X.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatBannedRights.html
 *
 * @param int $until_date Validity of said permissions (it is considered forever any value less then
 *     30 seconds or more then 366 days).
 * @param bool $view_messages If set, does not allow a user to view messages in a
 *     [supergroup/channel/chat](https://core.telegram.org/api/channel)
 * @param bool $send_messages If set, does not allow a user to send messages in a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $send_media If set, does not allow a user to send any media in a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $send_stickers If set, does not allow a user to send stickers in a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $send_gifs If set, does not allow a user to send gifs in a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $send_games If set, does not allow a user to send games in a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $send_inline If set, does not allow a user to use inline bots in a
 *     [supergroup/chat](https://core.telegram.org/api/channel).
 * @param bool $embed_links If set, does not allow a user to embed links in the messages of a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $send_polls If set, does not allow a user to send polls in a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $change_info If set, does not allow any user to change the description of a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $invite_users If set, does not allow any user to invite users in a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $pin_messages If set, does not allow any user to pin messages in a
 *     [supergroup/chat](https://core.telegram.org/api/channel)
 * @param bool $manage_topics If set, does not allow any user to create, delete or modify [forum
 *     topics »](https://core.telegram.org/api/forum#forum-topics).
 * @param bool $send_photos If set, does not allow a user to send photos in a
 *     [supergroup/chat](https://core.telegram.org/api/channel).
 * @param bool $send_videos If set, does not allow a user to send videos in a
 *     [supergroup/chat](https://core.telegram.org/api/channel).
 * @param bool $send_roundvideos If set, does not allow a user to send round videos in a
 *     [supergroup/chat](https://core.telegram.org/api/channel).
 * @param bool $send_audios If set, does not allow a user to send audio files in a
 *     [supergroup/chat](https://core.telegram.org/api/channel).
 * @param bool $send_voices If set, does not allow a user to send voice messages in a
 *     [supergroup/chat](https://core.telegram.org/api/channel).
 * @param bool $send_docs If set, does not allow a user to send documents in a
 *     [supergroup/chat](https://core.telegram.org/api/channel).
 * @param bool $send_plain If set, does not allow a user to send text messages in a
 *     [supergroup/chat](https://core.telegram.org/api/channel).
 * @param bool $edit_rank
 * @param bool $send_reactions
 * @param bool $manage_linked_peers
 */
final readonly class ChatBannedRights implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights
{
    use ConstructorTrait;

    public const TL = 'chatBannedRights';
    public const FLAG_TRUE = ['view_messages', 'send_messages', 'send_media', 'send_stickers', 'send_gifs', 'send_games', 'send_inline', 'embed_links', 'send_polls', 'change_info', 'invite_users', 'pin_messages', 'manage_topics', 'send_photos', 'send_videos', 'send_roundvideos', 'send_audios', 'send_voices', 'send_docs', 'send_plain', 'edit_rank', 'send_reactions', 'manage_linked_peers'];

    public function __construct(
        public int $until_date,
        public bool $view_messages = false,
        public bool $send_messages = false,
        public bool $send_media = false,
        public bool $send_stickers = false,
        public bool $send_gifs = false,
        public bool $send_games = false,
        public bool $send_inline = false,
        public bool $embed_links = false,
        public bool $send_polls = false,
        public bool $change_info = false,
        public bool $invite_users = false,
        public bool $pin_messages = false,
        public bool $manage_topics = false,
        public bool $send_photos = false,
        public bool $send_videos = false,
        public bool $send_roundvideos = false,
        public bool $send_audios = false,
        public bool $send_voices = false,
        public bool $send_docs = false,
        public bool $send_plain = false,
        public bool $edit_rank = false,
        public bool $send_reactions = false,
        public bool $manage_linked_peers = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            until_date: (int) ($data['until_date'] ?? 0),
            view_messages: (bool) ($data['view_messages'] ?? false),
            send_messages: (bool) ($data['send_messages'] ?? false),
            send_media: (bool) ($data['send_media'] ?? false),
            send_stickers: (bool) ($data['send_stickers'] ?? false),
            send_gifs: (bool) ($data['send_gifs'] ?? false),
            send_games: (bool) ($data['send_games'] ?? false),
            send_inline: (bool) ($data['send_inline'] ?? false),
            embed_links: (bool) ($data['embed_links'] ?? false),
            send_polls: (bool) ($data['send_polls'] ?? false),
            change_info: (bool) ($data['change_info'] ?? false),
            invite_users: (bool) ($data['invite_users'] ?? false),
            pin_messages: (bool) ($data['pin_messages'] ?? false),
            manage_topics: (bool) ($data['manage_topics'] ?? false),
            send_photos: (bool) ($data['send_photos'] ?? false),
            send_videos: (bool) ($data['send_videos'] ?? false),
            send_roundvideos: (bool) ($data['send_roundvideos'] ?? false),
            send_audios: (bool) ($data['send_audios'] ?? false),
            send_voices: (bool) ($data['send_voices'] ?? false),
            send_docs: (bool) ($data['send_docs'] ?? false),
            send_plain: (bool) ($data['send_plain'] ?? false),
            edit_rank: (bool) ($data['edit_rank'] ?? false),
            send_reactions: (bool) ($data['send_reactions'] ?? false),
            manage_linked_peers: (bool) ($data['manage_linked_peers'] ?? false),
        );
    }
}
