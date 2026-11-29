<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "help" (layer 234), tipizzati. Wrapper di $api->help->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Help
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Returns current configuration, including data center configuration.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getConfig.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Config
     */
    public function getConfig(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Config
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getConfig(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Config::class);
    }

    /**
     * Returns info on data center nearest to the user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getNearestDc.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\NearestDc
     */
    public function getNearestDc(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\NearestDc
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getNearestDc(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\NearestDc::class);
    }

    /**
     * Returns information on update availability for the current application.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getAppUpdate.html
     *
     * @param string|null $source Source
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\AppUpdate
     */
    public function getAppUpdate(
        string|null $source = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\AppUpdate
    {
        $_args = [];
        if ($source !== null) {
            $_args['source'] = $source;
        }

        return Hydrator::object($this->mp->help->getAppUpdate(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\AppUpdate::class);
    }

    /**
     * Returns localized text of a text message with an invitation.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getInviteText.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\InviteText
     */
    public function getInviteText(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\InviteText
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getInviteText(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\InviteText::class);
    }

    /**
     * Returns the support user for the 'ask a question' feature.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getSupport.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\Support
     */
    public function getSupport(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\Support
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getSupport(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\Support::class);
    }

    /**
     * Informs the server about the number of pending bot updates if they haven't been processed for
     *     a long time; for bots only
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.setBotUpdatesStatus.html
     *
     * @param int|null $pending_updates_count Number of pending updates
     * @param string|null $message Error message, if present
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotUpdatesStatus(
        int|null $pending_updates_count = null,
        string|null $message = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($pending_updates_count !== null) {
            $_args['pending_updates_count'] = $pending_updates_count;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return (bool) $this->mp->help->setBotUpdatesStatus(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get configuration for [CDN](https://core.telegram.org/cdn) file downloads.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getCdnConfig.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\CdnConfig
     */
    public function getCdnConfig(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\CdnConfig
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getCdnConfig(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\CdnConfig::class);
    }

    /**
     * Get recently used `t.me` links.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getRecentMeUrls.html
     *
     * @param string|null $referer Referrer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\RecentMeUrls
     */
    public function getRecentMeUrls(
        string|null $referer = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\RecentMeUrls
    {
        $_args = [];
        if ($referer !== null) {
            $_args['referer'] = $referer;
        }

        return Hydrator::object($this->mp->help->getRecentMeUrls(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\RecentMeUrls::class);
    }

    /**
     * Look for updates of telegram's terms of service
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getTermsOfServiceUpdate.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\TermsOfServiceUpdate
     */
    public function getTermsOfServiceUpdate(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfServiceUpdate
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getTermsOfServiceUpdate(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfServiceUpdate::class);
    }

    /**
     * Accept the new terms of service
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.acceptTermsOfService.html
     *
     * @param Type\DataJSON|array $id ID of terms of service
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function acceptTermsOfService(
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array $id,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];

        return (bool) $this->mp->help->acceptTermsOfService(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get info about an unsupported deep link, see [here for more info
     *     »](https://core.telegram.org/api/links#unsupported-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getDeepLinkInfo.html
     *
     * @param string|null $path Path component of a `tg:` link
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\DeepLinkInfo
     */
    public function getDeepLinkInfo(
        string|null $path = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\DeepLinkInfo
    {
        $_args = [];
        if ($path !== null) {
            $_args['path'] = $path;
        }

        return Hydrator::object($this->mp->help->getDeepLinkInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\DeepLinkInfo::class);
    }

    /**
     * Get app-specific configuration, see [client
     *     configuration](https://core.telegram.org/api/config#client-configuration) for more info on
     *     the result.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getAppConfig.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\AppConfig
     */
    public function getAppConfig(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\AppConfig
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->help->getAppConfig(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\AppConfig::class);
    }

    /**
     * Saves logs of application on the server.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.saveAppLog.html
     *
     * @param list<Type\InputAppEvent>|null $events List of input events
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveAppLog(
        array|null $events = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($events !== null) {
            $_args['events'] = $events;
        }

        return (bool) $this->mp->help->saveAppLog(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get [passport](https://core.telegram.org/passport) configuration
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getPassportConfig.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\PassportConfig
     */
    public function getPassportConfig(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\PassportConfig
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->help->getPassportConfig(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\PassportConfig::class);
    }

    /**
     * Get localized name of the telegram support user
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getSupportName.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\SupportName
     */
    public function getSupportName(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\SupportName
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getSupportName(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\SupportName::class);
    }

    /**
     * Can only be used by TSF members to obtain internal information.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getUserInfo.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\UserInfo
     */
    public function getUserInfo(
        int|string|array|object $user_id,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\UserInfo
    {
        $_args = ['user_id' => $user_id];

        return Hydrator::object($this->mp->help->getUserInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\UserInfo::class);
    }

    /**
     * Internal use
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.editUserInfo.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User
     * @param string|null $message Message
     * @param list<Type\MessageEntity>|null $entities [Message entities for styled
     *     text](https://core.telegram.org/api/entities)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\UserInfo
     */
    public function editUserInfo(
        int|string|array|object $user_id,
        string|null $message = null,
        array|null $entities = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\UserInfo
    {
        $_args = ['user_id' => $user_id];
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }

        return Hydrator::object($this->mp->help->editUserInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\UserInfo::class);
    }

    /**
     * Returns a set of useful suggestions and PSA/MTProxy sponsored peers, see [here
     *     »](https://core.telegram.org/api/config#suggestions) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getPromoData.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\PromoData
     */
    public function getPromoData(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\PromoData
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getPromoData(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\PromoData::class);
    }

    /**
     * Hide MTProxy/Public Service Announcement information
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.hidePromoData.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer to hide
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function hidePromoData(
        int|string|array|object $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];

        return (bool) $this->mp->help->hidePromoData(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Dismiss a [suggestion, see here for more info
     *     »](https://core.telegram.org/api/config#suggestions).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.dismissSuggestion.html
     *
     * @param Type\InputPeer|int|string|array|object $peer In the case of pending suggestions in
     *     [channels](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html),
     *     the channel ID.
     * @param string|null $suggestion [Suggestion, see here for more info
     *     »](https://core.telegram.org/api/config#suggestions).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function dismissSuggestion(
        int|string|array|object $peer,
        string|null $suggestion = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($suggestion !== null) {
            $_args['suggestion'] = $suggestion;
        }

        return (bool) $this->mp->help->dismissSuggestion(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get name, ISO code, localized name and phone codes/patterns of all available countries
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getCountriesList.html
     *
     * @param string|null $lang_code Language code of the current user
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\CountriesList
     */
    public function getCountriesList(
        string|null $lang_code = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\CountriesList
    {
        $_args = [];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->help->getCountriesList(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\CountriesList::class);
    }

    /**
     * Get Telegram Premium promotion information
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getPremiumPromo.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\PremiumPromo
     */
    public function getPremiumPromo(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\PremiumPromo
    {
        $_args = [];

        return Hydrator::object($this->mp->help->getPremiumPromo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\PremiumPromo::class);
    }

    /**
     * Get the set of [accent color palettes »](https://core.telegram.org/api/colors) that can be
     *     used for message accents.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getPeerColors.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\PeerColors
     */
    public function getPeerColors(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColors
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->help->getPeerColors(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColors::class);
    }

    /**
     * Get the set of [accent color palettes »](https://core.telegram.org/api/colors) that can be
     *     used in profile page backgrounds.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getPeerProfileColors.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\PeerColors
     */
    public function getPeerProfileColors(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColors
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->help->getPeerProfileColors(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColors::class);
    }

    /**
     * Returns timezone information that may be used elsewhere in the API, such as to set [Telegram
     *     Business opening hours »](https://core.telegram.org/api/business#opening-hours).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/help.getTimezonesList.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Help\TimezonesList
     */
    public function getTimezonesList(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Help\TimezonesList
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->help->getTimezonesList(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Help\TimezonesList::class);
    }
}
