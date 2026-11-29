<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "langpack" (layer 234), tipizzati. Wrapper di $api->langpack->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Langpack
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Get localization pack strings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/langpack.getLangPack.html
     *
     * @param string|null $lang_pack Platform identifier (i.e. `android`, `tdesktop`, etc).
     * @param string|null $lang_code Either an ISO 639-1 language code or a language pack name obtained
     *     from a [language pack
     *     link](https://core.telegram.org/api/links#language-pack-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\LangPackDifference
     */
    public function getLangPack(
        string|null $lang_pack = null,
        string|null $lang_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\LangPackDifference
    {
        $_args = [];
        if ($lang_pack !== null) {
            $_args['lang_pack'] = $lang_pack;
        }
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::object($this->mp->langpack->getLangPack(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\LangPackDifference::class);
    }

    /**
     * Get strings from a language pack
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/langpack.getStrings.html
     *
     * @param string|null $lang_pack Platform identifier (i.e. `android`, `tdesktop`, etc).
     * @param string|null $lang_code Either an ISO 639-1 language code or a language pack name obtained
     *     from a [language pack
     *     link](https://core.telegram.org/api/links#language-pack-links).
     * @param list<string>|null $keys Strings to get
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\LangPackString>
     */
    public function getStrings(
        string|null $lang_pack = null,
        string|null $lang_code = null,
        array|null $keys = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($lang_pack !== null) {
            $_args['lang_pack'] = $lang_pack;
        }
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }
        if ($keys !== null) {
            $_args['keys'] = $keys;
        }

        return Hydrator::list($this->mp->langpack->getStrings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\LangPackString::class);
    }

    /**
     * Get new strings in language pack
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/langpack.getDifference.html
     *
     * @param string|null $lang_pack Platform identifier (i.e. `android`, `tdesktop`, etc).
     * @param string|null $lang_code Either an ISO 639-1 language code or a language pack name obtained
     *     from a [language pack
     *     link](https://core.telegram.org/api/links#language-pack-links).
     * @param int|null $from_version Previous localization pack version
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\LangPackDifference
     */
    public function getDifference(
        string|null $lang_pack = null,
        string|null $lang_code = null,
        int|null $from_version = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\LangPackDifference
    {
        $_args = [];
        if ($lang_pack !== null) {
            $_args['lang_pack'] = $lang_pack;
        }
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }
        if ($from_version !== null) {
            $_args['from_version'] = $from_version;
        }

        return Hydrator::object($this->mp->langpack->getDifference(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\LangPackDifference::class);
    }

    /**
     * Get information about all languages in a localization pack
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/langpack.getLanguages.html
     *
     * @param string|null $lang_pack Platform identifier (i.e. `android`, `tdesktop`, etc).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\LangPackLanguage>
     */
    public function getLanguages(
        string|null $lang_pack = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($lang_pack !== null) {
            $_args['lang_pack'] = $lang_pack;
        }

        return Hydrator::list($this->mp->langpack->getLanguages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\LangPackLanguage::class);
    }

    /**
     * Get information about a language in a localization pack
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/langpack.getLanguage.html
     *
     * @param string|null $lang_pack Platform identifier (i.e. `android`, `tdesktop`, etc).
     * @param string|null $lang_code Either an ISO 639-1 language code or a language pack name obtained
     *     from a [language pack
     *     link](https://core.telegram.org/api/links#language-pack-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\LangPackLanguage
     */
    public function getLanguage(
        string|null $lang_pack = null,
        string|null $lang_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\LangPackLanguage
    {
        $_args = [];
        if ($lang_pack !== null) {
            $_args['lang_pack'] = $lang_pack;
        }
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::object($this->mp->langpack->getLanguage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\LangPackLanguage::class);
    }
}
