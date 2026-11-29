<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "stories" (layer 234), tipizzati. Wrapper di $api->stories->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Stories
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Check whether we can post stories as the specified peer.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.canSendStory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer from which we wish to post stories.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\CanSendStoryCount
     */
    public function canSendStory(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\CanSendStoryCount
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->stories->canSendStory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\CanSendStoryCount::class);
    }

    /**
     * Uploads a [Telegram Story](https://core.telegram.org/api/stories).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.sendStory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer to send the story as.
     * @param Type\InputMedia|array|object $media The story media.
     * @param bool|null $pinned Whether to add the story to the profile automatically upon expiration.
     *     If not set, the story will only be added to the archive, see [here
     *     »](https://core.telegram.org/api/stories) for more info.
     * @param bool|null $noforwards If set, disables forwards, screenshots, and downloads.
     * @param bool|null $fwd_modified Set this flag when reposting stories with
     *     `fwd_from_id`+`fwd_from_id`, if the `media` was modified before
     *     reposting.
     * @param list<Type\MediaArea>|null $media_areas [Media
     *     areas](https://core.telegram.org/api/stories#media-areas)
     *     associated to the story, see [here
     *     »](https://core.telegram.org/api/stories#media-areas)
     *     for more info.
     * @param string|null $caption Story caption.
     * @param list<Type\MessageEntity>|null $entities [Message entities for styled
     *     text](https://core.telegram.org/api/entities), if
     *     allowed by the [`stories_entities` client
     *     configuration parameter
     *     »](https://core.telegram.org/api/config#stories-entities).
     * @param list<Type\InputPrivacyRule>|null $privacy_rules [Privacy
     *     rules](https://core.telegram.org/api/privacy)
     *     for the story, indicating who can or can't
     *     view the story.
     * @param int|null $period Period after which the story is moved to archive (and to the profile if
     *     `pinned` is set), in seconds; must be one of `6 * 3600`, `12 * 3600`,
     *     `86400`, or `2 * 86400` for Telegram Premium users, and `86400`
     *     otherwise.
     * @param Type\InputPeer|int|string|array|object|null $fwd_from_id If set, indicates that this story
     *     is a repost of story with ID
     *     `fwd_from_story` posted by the
     *     peer in `fwd_from_id`.
     * @param int|null $fwd_from_story If set, indicates that this story is a repost of story with ID
     *     `fwd_from_story` posted by the peer in `fwd_from_id`.
     * @param list<int>|null $albums If set, adds the story to the specified albums.
     * @param Type\InputDocument|array|object|null $music
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendStory(
        int|string|array|object $peer,
        array|object $media,
        bool|null $pinned = null,
        bool|null $noforwards = null,
        bool|null $fwd_modified = null,
        array|null $media_areas = null,
        string|null $caption = null,
        array|null $entities = null,
        array|null $privacy_rules = null,
        int|null $period = null,
        int|string|array|object|null $fwd_from_id = null,
        int|null $fwd_from_story = null,
        array|null $albums = null,
        array|object|null $music = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'media' => $media];
        if ($pinned !== null) {
            $_args['pinned'] = $pinned;
        }
        if ($noforwards !== null) {
            $_args['noforwards'] = $noforwards;
        }
        if ($fwd_modified !== null) {
            $_args['fwd_modified'] = $fwd_modified;
        }
        if ($media_areas !== null) {
            $_args['media_areas'] = $media_areas;
        }
        if ($caption !== null) {
            $_args['caption'] = $caption;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($privacy_rules !== null) {
            $_args['privacy_rules'] = $privacy_rules;
        }
        if ($period !== null) {
            $_args['period'] = $period;
        }
        if ($fwd_from_id !== null) {
            $_args['fwd_from_id'] = $fwd_from_id;
        }
        if ($fwd_from_story !== null) {
            $_args['fwd_from_story'] = $fwd_from_story;
        }
        if ($albums !== null) {
            $_args['albums'] = $albums;
        }
        if ($music !== null) {
            $_args['music'] = $music;
        }

        return Hydrator::object($this->mp->stories->sendStory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Edit an uploaded [story](https://core.telegram.org/api/stories)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.editStory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the story was posted.
     * @param int|null $id ID of story to edit.
     * @param Type\InputMedia|array|object|null $media If specified, replaces the story media.
     * @param list<Type\MediaArea>|null $media_areas [Media
     *     areas](https://core.telegram.org/api/stories#media-areas)
     *     associated to the story, see [here
     *     »](https://core.telegram.org/api/stories#media-areas)
     *     for more info.
     * @param string|null $caption If specified, replaces the story caption.
     * @param list<Type\MessageEntity>|null $entities [Message entities for styled text in the
     *     caption](https://core.telegram.org/api/entities),
     *     if allowed by the [`stories_entities` client
     *     configuration parameter
     *     »](https://core.telegram.org/api/config#stories-entities).
     * @param list<Type\InputPrivacyRule>|null $privacy_rules If specified, alters the [privacy settings
     *     »](https://core.telegram.org/api/privacy)
     *     of the story, changing who can or can't
     *     view the story.
     * @param Type\InputDocument|array|object|null $music
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editStory(
        int|string|array|object $peer,
        int|null $id = null,
        array|object|null $media = null,
        array|null $media_areas = null,
        string|null $caption = null,
        array|null $entities = null,
        array|null $privacy_rules = null,
        array|object|null $music = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($media !== null) {
            $_args['media'] = $media;
        }
        if ($media_areas !== null) {
            $_args['media_areas'] = $media_areas;
        }
        if ($caption !== null) {
            $_args['caption'] = $caption;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($privacy_rules !== null) {
            $_args['privacy_rules'] = $privacy_rules;
        }
        if ($music !== null) {
            $_args['music'] = $music;
        }

        return Hydrator::object($this->mp->stories->editStory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Deletes some posted [stories](https://core.telegram.org/api/stories).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.deleteStories.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Channel/user from where to delete stories.
     * @param list<int>|null $id IDs of stories to delete.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<int>
     */
    public function deleteStories(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): array
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (array) Hydrator::deep($this->mp->stories->deleteStories(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * Pin or unpin one or more stories
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.togglePinned.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where to pin or unpin stories
     * @param list<int>|null $id IDs of stories to pin or unpin
     * @param bool|null $pinned Whether to pin or unpin the stories
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<int>
     */
    public function togglePinned(
        int|string|array|object $peer,
        array|null $id = null,
        bool|null $pinned = null,
        array $_extra = [],
    ): array
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($pinned !== null) {
            $_args['pinned'] = $pinned;
        }

        return (array) Hydrator::deep($this->mp->stories->togglePinned(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * Fetch the List of active (or active and hidden) stories, see [here
     *     »](https://core.telegram.org/api/stories#watching-stories) for more info on watching
     *     stories.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getAllStories.html
     *
     * @param bool|null $next If `next` and `state` are both set, uses the passed `state` to paginate to
     *     the next results; if neither `state` nor `next` are set, fetches the
     *     initial page; if `state` is set and `next` is not set, check for changes
     *     in the active/hidden peerset, see [here
     *     »](https://core.telegram.org/api/stories#watching-stories) for more info
     *     on the full flow.
     * @param bool|null $hidden If set, fetches the hidden active story list, otherwise fetches the
     *     active story list, see [here
     *     »](https://core.telegram.org/api/stories#watching-stories) for more
     *     info on the full flow.
     * @param string|null $state If `next` and `state` are both set, uses the passed `state` to paginate
     *     to the next results; if neither `state` nor `next` are set, fetches the
     *     initial page; if `state` is set and `next` is not set, check for
     *     changes in the active/hidden peerset, see [here
     *     »](https://core.telegram.org/api/stories#watching-stories) for more
     *     info on the full flow.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\AllStories
     */
    public function getAllStories(
        bool|null $next = null,
        bool|null $hidden = null,
        string|null $state = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\AllStories
    {
        $_args = [];
        if ($next !== null) {
            $_args['next'] = $next;
        }
        if ($hidden !== null) {
            $_args['hidden'] = $hidden;
        }
        if ($state !== null) {
            $_args['state'] = $state;
        }

        return Hydrator::object($this->mp->stories->getAllStories(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\AllStories::class);
    }

    /**
     * Fetch the [stories](https://core.telegram.org/api/stories#pinned-or-archived-stories) pinned
     *     on a peer's profile.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getPinnedStories.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer whose pinned stories should be fetched
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\Stories
     */
    public function getPinnedStories(
        int|string|array|object $peer,
        int|null $offset_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories
    {
        $_args = ['peer' => $peer];
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->stories->getPinnedStories(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories::class);
    }

    /**
     * Fetch the [story archive
     *     »](https://core.telegram.org/api/stories#pinned-or-archived-stories) of a peer we control.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getStoriesArchive.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer whose archived stories should be fetched
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\Stories
     */
    public function getStoriesArchive(
        int|string|array|object $peer,
        int|null $offset_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories
    {
        $_args = ['peer' => $peer];
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->stories->getStoriesArchive(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories::class);
    }

    /**
     * Obtain full info about a set of [stories](https://core.telegram.org/api/stories) by their
     *     IDs.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getStoriesByID.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the stories were posted
     * @param list<int>|null $id Story IDs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\Stories
     */
    public function getStoriesByID(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->stories->getStoriesByID(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories::class);
    }

    /**
     * Hide the active stories of a specific peer, preventing them from being displayed on the
     *     action bar on the homescreen.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.toggleAllStoriesHidden.html
     *
     * @param bool|null $hidden Whether to hide or unhide all active stories of the peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleAllStoriesHidden(
        bool|null $hidden = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($hidden !== null) {
            $_args['hidden'] = $hidden;
        }

        return (bool) $this->mp->stories->toggleAllStoriesHidden(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Mark all stories up to a certain ID as read, for a given peer; will emit an
     *     [updateReadStories](https://docs.madelineproto.xyz/API_docs/constructors/updateReadStories.html)
     *     update to all logged-in sessions.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.readStories.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer whose stories should be marked as
     *     read.
     * @param int|null $max_id Mark all stories up to and including this ID as read
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<int>
     */
    public function readStories(
        int|string|array|object $peer,
        int|null $max_id = null,
        array $_extra = [],
    ): array
    {
        $_args = ['peer' => $peer];
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }

        return (array) Hydrator::deep($this->mp->stories->readStories(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * Increment the view counter of one or more stories.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.incrementStoryViews.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the stories were posted.
     * @param list<int>|null $id IDs of the stories (maximum 200 at a time).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function incrementStoryViews(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->stories->incrementStoryViews(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Obtain the list of users that have viewed a specific [story we
     *     posted](https://core.telegram.org/api/stories)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getStoryViewsList.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the story was posted
     * @param bool|null $just_contacts Whether to only fetch view reaction/views made by our
     *     [contacts](https://core.telegram.org/api/contacts)
     * @param bool|null $reactions_first Whether to return
     *     [storyView](https://docs.madelineproto.xyz/API_docs/constructors/storyView.html)
     *     info about users that reacted to the story (i.e. if set, the
     *     server will first sort results by view date as usual, and then
     *     also additionally sort the list by putting
     *     [storyView](https://docs.madelineproto.xyz/API_docs/constructors/storyView.html)s
     *     with an associated reaction first in the list). Ignored if
     *     `forwards_first` is set.
     * @param bool|null $forwards_first If set, returns forwards and reposts first, then reactions, then
     *     other views; otherwise returns interactions sorted just by
     *     interaction date.
     * @param string|null $q Search for specific peers
     * @param int|null $id Story ID
     * @param string|null $offset Offset for pagination, obtained from
     *     [stories.storyViewsList](https://docs.madelineproto.xyz/API_docs/constructors/stories.storyViewsList.html).`next_offset`
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\StoryViewsList
     */
    public function getStoryViewsList(
        int|string|array|object $peer,
        bool|null $just_contacts = null,
        bool|null $reactions_first = null,
        bool|null $forwards_first = null,
        string|null $q = null,
        int|null $id = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryViewsList
    {
        $_args = ['peer' => $peer];
        if ($just_contacts !== null) {
            $_args['just_contacts'] = $just_contacts;
        }
        if ($reactions_first !== null) {
            $_args['reactions_first'] = $reactions_first;
        }
        if ($forwards_first !== null) {
            $_args['forwards_first'] = $forwards_first;
        }
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->stories->getStoryViewsList(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryViewsList::class);
    }

    /**
     * Obtain info about the view count, forward count, reactions and recent viewers of one or more
     *     [stories](https://core.telegram.org/api/stories).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getStoriesViews.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer whose stories should be fetched
     * @param list<int>|null $id Story IDs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\StoryViews
     */
    public function getStoriesViews(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryViews
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->stories->getStoriesViews(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryViews::class);
    }

    /**
     * Generate a [story deep link](https://core.telegram.org/api/links#story-links) for a specific
     *     story
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.exportStoryLink.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the story was posted
     * @param int|null $id Story ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ExportedStoryLink
     */
    public function exportStoryLink(
        int|string|array|object $peer,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ExportedStoryLink
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->stories->exportStoryLink(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ExportedStoryLink::class);
    }

    /**
     * Report a story.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.report.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer that uploaded the story.
     * @param list<int>|null $id IDs of the stories to report.
     * @param string|null $option Menu option, intially empty
     * @param string|null $message Comment for report moderation
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ReportResult
     */
    public function report(
        int|string|array|object $peer,
        array|null $id = null,
        string|null $option = null,
        string|null $message = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($option !== null) {
            $_args['option'] = $option;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return Hydrator::object($this->mp->stories->report(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult::class);
    }

    /**
     * Activates [stories stealth mode](https://core.telegram.org/api/stories#stealth-mode), see
     *     [here »](https://core.telegram.org/api/stories#stealth-mode) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.activateStealthMode.html
     *
     * @param bool|null $past Whether to erase views from any stories opened in the past
     *     [`stories_stealth_past_period` seconds
     *     »](https://core.telegram.org/api/config#stories-stealth-past-period), as
     *     specified by the [client
     *     configuration](https://core.telegram.org/api/config#client-configuration).
     * @param bool|null $future Whether to hide future story views for the next
     *     [`stories_stealth_future_period` seconds
     *     »](https://core.telegram.org/api/config#stories-stealth-future-period),
     *     as specified by the [client
     *     configuration](https://core.telegram.org/api/config#client-configuration).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function activateStealthMode(
        bool|null $past = null,
        bool|null $future = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($past !== null) {
            $_args['past'] = $past;
        }
        if ($future !== null) {
            $_args['future'] = $future;
        }

        return Hydrator::object($this->mp->stories->activateStealthMode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * React to a story.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.sendReaction.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer that sent the story
     * @param Type\Reaction|array $reaction Reaction
     * @param bool|null $add_to_recent Whether to add this reaction to the [recent reactions list
     *     »](https://core.telegram.org/api/reactions#recent-reactions).
     * @param int|null $story_id ID of the story to react to
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendReaction(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\Reaction|array $reaction,
        bool|null $add_to_recent = null,
        int|null $story_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'reaction' => $reaction];
        if ($add_to_recent !== null) {
            $_args['add_to_recent'] = $add_to_recent;
        }
        if ($story_id !== null) {
            $_args['story_id'] = $story_id;
        }

        return Hydrator::object($this->mp->stories->sendReaction(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Fetch the full active [story list](https://core.telegram.org/api/stories#watching-stories) of
     *     a specific peer.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getPeerStories.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer whose stories should be fetched
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\PeerStories
     */
    public function getPeerStories(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\PeerStories
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->stories->getPeerStories(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\PeerStories::class);
    }

    /**
     * Obtain the latest read story ID for all peers when first logging in, returned as a list of
     *     [updateReadStories](https://docs.madelineproto.xyz/API_docs/constructors/updateReadStories.html)
     *     updates, see [here »](https://core.telegram.org/api/stories#watching-stories) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getAllReadPeerStories.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getAllReadPeerStories(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];

        return Hydrator::object($this->mp->stories->getAllReadPeerStories(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get the IDs of the maximum read stories for a set of peers.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getPeerMaxIDs.html
     *
     * @param list<Type\InputPeer>|null $id Peers
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\RecentStory>
     */
    public function getPeerMaxIDs(
        array|null $id = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::list($this->mp->stories->getPeerMaxIDs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\RecentStory::class);
    }

    /**
     * Obtain a list of channels where the user can post
     *     [stories](https://core.telegram.org/api/stories)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getChatsToSend.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getChatsToSend(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = [];

        return Hydrator::object($this->mp->stories->getChatsToSend(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * Hide the active stories of a user, preventing them from being displayed on the action bar on
     *     the homescreen, see [here
     *     »](https://core.telegram.org/api/stories#hiding-stories-of-other-users) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.togglePeerStoriesHidden.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer whose stories should be (un)hidden.
     * @param bool|null $hidden Whether to hide or unhide stories.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function togglePeerStoriesHidden(
        int|string|array|object $peer,
        bool|null $hidden = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($hidden !== null) {
            $_args['hidden'] = $hidden;
        }

        return (bool) $this->mp->stories->togglePeerStoriesHidden(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get the [reaction](https://core.telegram.org/api/reactions) and interaction list of a
     *     [story](https://core.telegram.org/api/stories) posted to a channel, along with the sender of
     *     each reaction.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getStoryReactionsList.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Channel
     * @param bool|null $forwards_first If set, returns forwards and reposts first, then reactions, then
     *     other views; otherwise returns interactions sorted just by
     *     interaction date.
     * @param int|null $id [Story](https://core.telegram.org/api/stories) ID
     * @param Type\Reaction|array|null $reaction Get only reactions of this type
     * @param string|null $offset Offset for pagination (taken from the `next_offset` field of the
     *     returned
     *     [stories.StoryReactionsList](https://docs.madelineproto.xyz/API_docs/types/stories.StoryReactionsList.html));
     *     empty in the first request.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\StoryReactionsList
     */
    public function getStoryReactionsList(
        int|string|array|object $peer,
        bool|null $forwards_first = null,
        int|null $id = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\Reaction|array|null $reaction = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryReactionsList
    {
        $_args = ['peer' => $peer];
        if ($forwards_first !== null) {
            $_args['forwards_first'] = $forwards_first;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($reaction !== null) {
            $_args['reaction'] = $reaction;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->stories->getStoryReactionsList(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryReactionsList::class);
    }

    /**
     * Pin some stories to the top of the profile, see [here
     *     »](https://core.telegram.org/api/stories#pinned-or-archived-stories) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.togglePinnedToTop.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where to pin stories.
     * @param list<int>|null $id IDs of the stories to pin (max
     *     [stories_pinned_to_top_count_max](https://core.telegram.org/api/config#stories-pinned-to-top-count-max)).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function togglePinnedToTop(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->stories->togglePinnedToTop(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Globally search for [stories](https://core.telegram.org/api/stories) using a hashtag or a
     *     [location media area](https://core.telegram.org/api/stories#location-tags), see [here
     *     »](https://core.telegram.org/api/stories#searching-stories) for more info on the full flow.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.searchPosts.html
     *
     * @param string|null $hashtag Hashtag (without the `#`)
     * @param Type\MediaArea|array|null $area A
     *     [mediaAreaGeoPoint](https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaGeoPoint.html)
     *     or a
     *     [mediaAreaVenue](https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaVenue.html).
     *     Note
     *     [mediaAreaGeoPoint](https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaGeoPoint.html)
     *     areas may be searched only if they have an associated
     *     `address`.
     * @param Type\InputPeer|int|string|array|object|null $peer If set, returns only stories posted by
     *     this peer.
     * @param string|null $offset Offset for [pagination](https://core.telegram.org/api/offsets):
     *     initially an empty string, then the `next_offset` from the previously
     *     returned
     *     [stories.foundStories](https://docs.madelineproto.xyz/API_docs/constructors/stories.foundStories.html).
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\FoundStories
     */
    public function searchPosts(
        string|null $hashtag = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea|array|null $area = null,
        int|string|array|object|null $peer = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\FoundStories
    {
        $_args = [];
        if ($hashtag !== null) {
            $_args['hashtag'] = $hashtag;
        }
        if ($area !== null) {
            $_args['area'] = $area;
        }
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->stories->searchPosts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\FoundStories::class);
    }

    /**
     * Creates a [story album](https://core.telegram.org/api/stories#story-albums).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.createAlbum.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The owned peer where to create the album.
     * @param string|null $title Album name.
     * @param list<int>|null $stories Stories to add to the album.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\StoryAlbum
     */
    public function createAlbum(
        int|string|array|object $peer,
        string|null $title = null,
        array|null $stories = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\StoryAlbum
    {
        $_args = ['peer' => $peer];
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($stories !== null) {
            $_args['stories'] = $stories;
        }

        return Hydrator::object($this->mp->stories->createAlbum(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StoryAlbum::class);
    }

    /**
     * Rename a [story albums »](https://core.telegram.org/api/stories#story-albums), or add,
     *     delete or reorder stories in it.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.updateAlbum.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the album is posted.
     * @param int|null $album_id Album ID.
     * @param string|null $title New album title.
     * @param list<int>|null $delete_stories If set, deletes the specified stories from the album.
     * @param list<int>|null $add_stories If set, adds the specified stories to the album.
     * @param list<int>|null $order If set, reorders the stories in the album by their IDs.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\StoryAlbum
     */
    public function updateAlbum(
        int|string|array|object $peer,
        int|null $album_id = null,
        string|null $title = null,
        array|null $delete_stories = null,
        array|null $add_stories = null,
        array|null $order = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\StoryAlbum
    {
        $_args = ['peer' => $peer];
        if ($album_id !== null) {
            $_args['album_id'] = $album_id;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($delete_stories !== null) {
            $_args['delete_stories'] = $delete_stories;
        }
        if ($add_stories !== null) {
            $_args['add_stories'] = $add_stories;
        }
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return Hydrator::object($this->mp->stories->updateAlbum(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StoryAlbum::class);
    }

    /**
     * Reorder [story albums on a profile »](https://core.telegram.org/api/stories#story-albums).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.reorderAlbums.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the albums are located.
     * @param list<int>|null $order New order of the albums.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderAlbums(
        int|string|array|object $peer,
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->stories->reorderAlbums(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Delete a [story album](https://core.telegram.org/api/stories#story-albums).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.deleteAlbum.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Owned peer where the album is located.
     * @param int|null $album_id ID of the album to delete.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteAlbum(
        int|string|array|object $peer,
        int|null $album_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($album_id !== null) {
            $_args['album_id'] = $album_id;
        }

        return (bool) $this->mp->stories->deleteAlbum(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get [story albums](https://core.telegram.org/api/stories#story-albums) created by a peer.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getAlbums.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer.
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     The `hash` from a previously returned
     *     [stories.albums](https://docs.madelineproto.xyz/API_docs/constructors/stories.albums.html),
     *     to avoid returning any results if they haven't changed.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\Albums
     */
    public function getAlbums(
        int|string|array|object $peer,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Albums
    {
        $_args = ['peer' => $peer];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->stories->getAlbums(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Albums::class);
    }

    /**
     * Get stories in a [story album »](https://core.telegram.org/api/stories#story-albums).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.getAlbumStories.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the album is posted.
     * @param int|null $album_id ID of the album.
     * @param int|null $offset Offset for [pagination](https://core.telegram.org/api/offsets).
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stories\Stories
     */
    public function getAlbumStories(
        int|string|array|object $peer,
        int|null $album_id = null,
        int|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories
    {
        $_args = ['peer' => $peer];
        if ($album_id !== null) {
            $_args['album_id'] = $album_id;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->stories->getAlbumStories(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories::class);
    }

    /**
     * stories.startLive parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stories.startLive.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $pinned
     * @param bool|null $noforwards
     * @param bool|null $rtmp_stream
     * @param string|null $caption
     * @param list<Type\MessageEntity>|null $entities
     * @param list<Type\InputPrivacyRule>|null $privacy_rules
     * @param bool|null $messages_enabled
     * @param int|null $send_paid_messages_stars
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function startLive(
        int|string|array|object $peer,
        bool|null $pinned = null,
        bool|null $noforwards = null,
        bool|null $rtmp_stream = null,
        string|null $caption = null,
        array|null $entities = null,
        array|null $privacy_rules = null,
        bool|null $messages_enabled = null,
        int|null $send_paid_messages_stars = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($pinned !== null) {
            $_args['pinned'] = $pinned;
        }
        if ($noforwards !== null) {
            $_args['noforwards'] = $noforwards;
        }
        if ($rtmp_stream !== null) {
            $_args['rtmp_stream'] = $rtmp_stream;
        }
        if ($caption !== null) {
            $_args['caption'] = $caption;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($privacy_rules !== null) {
            $_args['privacy_rules'] = $privacy_rules;
        }
        if ($messages_enabled !== null) {
            $_args['messages_enabled'] = $messages_enabled;
        }
        if ($send_paid_messages_stars !== null) {
            $_args['send_paid_messages_stars'] = $send_paid_messages_stars;
        }

        return Hydrator::object($this->mp->stories->startLive(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }
}
