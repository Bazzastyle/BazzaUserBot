<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "feed" (layer 239), tipizzati. Wrapper di $api->feed->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Feed
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * feed.getFeed parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.getFeed.html
     *
     * @param bool|null $offset_to_max_read
     * @param int|null $filter_id
     * @param Type\FeedSourcesSettings|array|null $settings
     * @param Type\FeedPosition|array|null $offset_position
     * @param int|null $add_offset
     * @param int|null $limit
     * @param Type\FeedPosition|array|null $max_position
     * @param Type\FeedPosition|array|null $min_position
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Feed\FeedMessages
     */
    public function getFeed(
        bool|null $offset_to_max_read = null,
        int|null $filter_id = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\FeedSourcesSettings|array|null $settings = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition|array|null $offset_position = null,
        int|null $add_offset = null,
        int|null $limit = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition|array|null $max_position = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition|array|null $min_position = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Feed\FeedMessages
    {
        $_args = [];
        if ($offset_to_max_read !== null) {
            $_args['offset_to_max_read'] = $offset_to_max_read;
        }
        if ($filter_id !== null) {
            $_args['filter_id'] = $filter_id;
        }
        if ($settings !== null) {
            $_args['settings'] = $settings;
        }
        if ($offset_position !== null) {
            $_args['offset_position'] = $offset_position;
        }
        if ($add_offset !== null) {
            $_args['add_offset'] = $add_offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_position !== null) {
            $_args['max_position'] = $max_position;
        }
        if ($min_position !== null) {
            $_args['min_position'] = $min_position;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->feed->getFeed(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Feed\FeedMessages::class);
    }

    /**
     * feed.readFeed parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.readFeed.html
     *
     * @param Type\FeedPosition|array $max_position
     * @param int|null $filter_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function readFeed(
        \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition|array $max_position,
        int|null $filter_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['max_position' => $max_position];
        if ($filter_id !== null) {
            $_args['filter_id'] = $filter_id;
        }

        return Hydrator::object($this->mp->feed->readFeed(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * feed.getForYou parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.getForYou.html
     *
     * @param bool|null $refresh
     * @param string|null $query
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Feed\ForYouFeed
     */
    public function getForYou(
        bool|null $refresh = null,
        string|null $query = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Feed\ForYouFeed
    {
        $_args = [];
        if ($refresh !== null) {
            $_args['refresh'] = $refresh;
        }
        if ($query !== null) {
            $_args['query'] = $query;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->feed->getForYou(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Feed\ForYouFeed::class);
    }

    /**
     * feed.getInterestCategories parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.getInterestCategories.html
     *
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Feed\InterestCategories
     */
    public function getInterestCategories(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Feed\InterestCategories
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->feed->getInterestCategories(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Feed\InterestCategories::class);
    }

    /**
     * feed.setInterestCategories parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.setInterestCategories.html
     *
     * @param list<int>|null $category_ids
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setInterestCategories(
        array|null $category_ids = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($category_ids !== null) {
            $_args['category_ids'] = $category_ids;
        }

        return (bool) $this->mp->feed->setInterestCategories(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * feed.likePost parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.likePost.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function likePost(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return (bool) $this->mp->feed->likePost(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * feed.dislikePost parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.dislikePost.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function dislikePost(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return (bool) $this->mp->feed->dislikePost(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * feed.getSponsoredMessages parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.getSponsoredMessages.html
     *
     * @param bool|null $for_you
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SponsoredMessages
     */
    public function getSponsoredMessages(
        bool|null $for_you = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SponsoredMessages
    {
        $_args = [];
        if ($for_you !== null) {
            $_args['for_you'] = $for_you;
        }

        return Hydrator::object($this->mp->feed->getSponsoredMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SponsoredMessages::class);
    }

    /**
     * feed.getSettings parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.getSettings.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\FeedSettings
     */
    public function getSettings(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings
    {
        $_args = [];

        return Hydrator::object($this->mp->feed->getSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings::class);
    }

    /**
     * feed.setSelectedTab parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.setSelectedTab.html
     *
     * @param bool|null $open_added
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\FeedSettings
     */
    public function setSelectedTab(
        bool|null $open_added = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings
    {
        $_args = [];
        if ($open_added !== null) {
            $_args['open_added'] = $open_added;
        }

        return Hydrator::object($this->mp->feed->setSelectedTab(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings::class);
    }

    /**
     * feed.setExpandedView parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.setExpandedView.html
     *
     * @param bool|null $expanded_view
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\FeedSettings
     */
    public function setExpandedView(
        bool|null $expanded_view = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings
    {
        $_args = [];
        if ($expanded_view !== null) {
            $_args['expanded_view'] = $expanded_view;
        }

        return Hydrator::object($this->mp->feed->setExpandedView(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings::class);
    }

    /**
     * feed.setForYouSettings parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.setForYouSettings.html
     *
     * @param string|null $translate_to_lang
     * @param list<string>|null $do_not_translate_langs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\FeedSettings
     */
    public function setForYouSettings(
        string|null $translate_to_lang = null,
        array|null $do_not_translate_langs = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings
    {
        $_args = [];
        if ($translate_to_lang !== null) {
            $_args['translate_to_lang'] = $translate_to_lang;
        }
        if ($do_not_translate_langs !== null) {
            $_args['do_not_translate_langs'] = $do_not_translate_langs;
        }

        return Hydrator::object($this->mp->feed->setForYouSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings::class);
    }

    /**
     * feed.translatePosts parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.translatePosts.html
     *
     * @param list<Type\InputFeedPost>|null $posts
     * @param string|null $to_lang
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\TranslatedText
     */
    public function translatePosts(
        array|null $posts = null,
        string|null $to_lang = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranslatedText
    {
        $_args = [];
        if ($posts !== null) {
            $_args['posts'] = $posts;
        }
        if ($to_lang !== null) {
            $_args['to_lang'] = $to_lang;
        }

        return Hydrator::object($this->mp->feed->translatePosts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranslatedText::class);
    }

    /**
     * feed.getHiddenChannels parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.getHiddenChannels.html
     *
     * @param string|null $query
     * @param string|null $offset
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Feed\HiddenChannels
     */
    public function getHiddenChannels(
        string|null $query = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Feed\HiddenChannels
    {
        $_args = [];
        if ($query !== null) {
            $_args['query'] = $query;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->feed->getHiddenChannels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Feed\HiddenChannels::class);
    }

    /**
     * feed.setChannelHidden parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/feed.setChannelHidden.html
     *
     * @param Type\InputChannel|int|string|array|object $channel
     * @param bool|null $hidden
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setChannelHidden(
        int|string|array|object $channel,
        bool|null $hidden = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];
        if ($hidden !== null) {
            $_args['hidden'] = $hidden;
        }

        return (bool) $this->mp->feed->setChannelHidden(...Hydrator::toWire($_args + $_extra));
    }
}
