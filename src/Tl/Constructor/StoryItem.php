<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyItem.html
 *
 * @param int $id ID of the story.
 * @param int $date When was the story posted.
 * @param int $expire_date When does the story expire.
 * @param Type\MessageMedia $media Story media.
 * @param bool $pinned Whether this story is pinned on the user's profile
 * @param bool $public Whether this story is public and can be viewed by everyone
 * @param bool $close_friends Whether this story can only be viewed by [our close friends, see here
 *     »](https://core.telegram.org/api/privacy) for more info
 * @param bool $min Full information about this story was omitted for space and performance reasons;
 *     use
 *     [stories.getStoriesByID](https://docs.madelineproto.xyz/API_docs/methods/stories.getStoriesByID.html)
 *     to fetch full info about this story when and if needed.
 * @param bool $noforwards Whether this story is
 *     [protected](https://telegram.org/blog/protected-content-delete-by-date-and-more)
 *     and thus cannot be forwarded; clients should also prevent users from
 *     saving attached media (i.e. videos should only be streamed, photos should
 *     be kept in RAM, et cetera).
 * @param bool $edited Indicates whether the story was edited.
 * @param bool $contacts Whether this story can only be viewed by our contacts
 * @param bool $selected_contacts Whether this story can only be viewed by a select list of our
 *     contacts
 * @param bool $out indicates whether we sent this story.
 * @param Type\Peer|null $from_id Sender of the story.
 * @param Type\StoryFwdHeader|null $fwd_from For [reposted stories
 *     »](https://core.telegram.org/api/stories#reposting-stories),
 *     contains info about the original story.
 * @param string|null $caption Story caption.
 * @param list<Type\MessageEntity>|null $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param list<Type\MediaArea>|null $media_areas List of media areas, see [here
 *     »](https://core.telegram.org/api/stories#media-areas)
 *     for more info on media areas.
 * @param list<Type\PrivacyRule>|null $privacy [Privacy
 *     rules](https://core.telegram.org/api/privacy)
 *     indicating who can and can't view this story
 * @param Type\StoryViews|null $views View date and reaction information
 * @param Type\Reaction|null $sent_reaction The reaction we sent.
 * @param list<int>|null $albums [Albums](https://core.telegram.org/api/stories#story-albums) this
 *     story is part of.
 * @param Type\Document|null $music
 */
final readonly class StoryItem implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem
{
    use ConstructorTrait;

    public const TL = 'storyItem';
    public const FLAG_TRUE = ['pinned', 'public', 'close_friends', 'min', 'noforwards', 'edited', 'contacts', 'selected_contacts', 'out'];

    public function __construct(
        public int $id,
        public int $date,
        public int $expire_date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media,
        public bool $pinned = false,
        public bool $public = false,
        public bool $close_friends = false,
        public bool $min = false,
        public bool $noforwards = false,
        public bool $edited = false,
        public bool $contacts = false,
        public bool $selected_contacts = false,
        public bool $out = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StoryFwdHeader $fwd_from = null,
        public ?string $caption = null,
        public ?array $entities = null,
        public ?array $media_areas = null,
        public ?array $privacy = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StoryViews $views = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Reaction $sent_reaction = null,
        public ?array $albums = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $music = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            expire_date: (int) ($data['expire_date'] ?? 0),
            media: Hydrator::object($data['media'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class),
            pinned: (bool) ($data['pinned'] ?? false),
            public: (bool) ($data['public'] ?? false),
            close_friends: (bool) ($data['close_friends'] ?? false),
            min: (bool) ($data['min'] ?? false),
            noforwards: (bool) ($data['noforwards'] ?? false),
            edited: (bool) ($data['edited'] ?? false),
            contacts: (bool) ($data['contacts'] ?? false),
            selected_contacts: (bool) ($data['selected_contacts'] ?? false),
            out: (bool) ($data['out'] ?? false),
            from_id: isset($data['from_id']) ? Hydrator::object($data['from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            fwd_from: isset($data['fwd_from']) ? Hydrator::object($data['fwd_from'], \Bazzastyle\BazzaUserBot\Tl\Type\StoryFwdHeader::class) : null,
            caption: isset($data['caption']) ? (string) $data['caption'] : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            media_areas: isset($data['media_areas']) ? Hydrator::list($data['media_areas'], \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea::class) : null,
            privacy: isset($data['privacy']) ? Hydrator::list($data['privacy'], \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyRule::class) : null,
            views: isset($data['views']) ? Hydrator::object($data['views'], \Bazzastyle\BazzaUserBot\Tl\Type\StoryViews::class) : null,
            sent_reaction: isset($data['sent_reaction']) ? Hydrator::object($data['sent_reaction'], \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class) : null,
            albums: isset($data['albums']) ? Hydrator::deep($data['albums']) : null,
            music: isset($data['music']) ? Hydrator::object($data['music'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
