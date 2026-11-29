<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "chatlists" (layer 234), tipizzati. Wrapper di $api->chatlists->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Chatlists
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Export a [folder »](https://core.telegram.org/api/folders), creating a [chat folder deep
     *     link »](https://core.telegram.org/api/links#chat-folder-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.exportChatlistInvite.html
     *
     * @param Type\InputChatlist|array $chatlist The folder to export
     * @param string|null $title An optional name for the link
     * @param list<Type\InputPeer>|null $peers The list of channels, group and supergroups to share with
     *     the link. Basic groups will automatically be [converted
     *     to
     *     supergroups](https://core.telegram.org/api/channel#migration)
     *     when invoking the method.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Chatlists\ExportedChatlistInvite
     */
    public function exportChatlistInvite(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        string|null $title = null,
        array|null $peers = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ExportedChatlistInvite
    {
        $_args = ['chatlist' => $chatlist];
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($peers !== null) {
            $_args['peers'] = $peers;
        }

        return Hydrator::object($this->mp->chatlists->exportChatlistInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ExportedChatlistInvite::class);
    }

    /**
     * Delete a previously created [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.deleteExportedInvite.html
     *
     * @param Type\InputChatlist|array $chatlist The related folder
     * @param string|null $slug `slug` obtained from the [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteExportedInvite(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        string|null $slug = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['chatlist' => $chatlist];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return (bool) $this->mp->chatlists->deleteExportedInvite(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Edit a [chat folder deep link »](https://core.telegram.org/api/links#chat-folder-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.editExportedInvite.html
     *
     * @param Type\InputChatlist|array $chatlist Folder ID
     * @param string|null $slug `slug` obtained from the [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links).
     * @param string|null $title If set, sets a new name for the link
     * @param list<Type\InputPeer>|null $peers If set, changes the list of peers shared with the link
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ExportedChatlistInvite
     */
    public function editExportedInvite(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        string|null $slug = null,
        string|null $title = null,
        array|null $peers = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatlistInvite
    {
        $_args = ['chatlist' => $chatlist];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($peers !== null) {
            $_args['peers'] = $peers;
        }

        return Hydrator::object($this->mp->chatlists->editExportedInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatlistInvite::class);
    }

    /**
     * List all [chat folder deep links »](https://core.telegram.org/api/links#chat-folder-links)
     *     associated to a folder
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.getExportedInvites.html
     *
     * @param Type\InputChatlist|array $chatlist The folder
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Chatlists\ExportedInvites
     */
    public function getExportedInvites(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ExportedInvites
    {
        $_args = ['chatlist' => $chatlist];

        return Hydrator::object($this->mp->chatlists->getExportedInvites(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ExportedInvites::class);
    }

    /**
     * Obtain information about a [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.checkChatlistInvite.html
     *
     * @param string|null $slug `slug` obtained from the [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Chatlists\ChatlistInvite
     */
    public function checkChatlistInvite(
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ChatlistInvite
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->chatlists->checkChatlistInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ChatlistInvite::class);
    }

    /**
     * Import a [chat folder deep link »](https://core.telegram.org/api/links#chat-folder-links),
     *     joining some or all the chats in the folder.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.joinChatlistInvite.html
     *
     * @param string|null $slug `slug` obtained from a [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links).
     * @param list<Type\InputPeer>|null $peers List of new chats to join, fetched using
     *     [chatlists.checkChatlistInvite](https://docs.madelineproto.xyz/API_docs/methods/chatlists.checkChatlistInvite.html)
     *     and filtered as specified in the [documentation
     *     »](https://core.telegram.org/api/folders#shared-folders).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function joinChatlistInvite(
        string|null $slug = null,
        array|null $peers = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }
        if ($peers !== null) {
            $_args['peers'] = $peers;
        }

        return Hydrator::object($this->mp->chatlists->joinChatlistInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Fetch new chats associated with an imported [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links). Must be invoked at most every
     *     `chatlist_update_period` seconds (as per the related [client configuration parameter
     *     »](https://core.telegram.org/api/config#chatlist-update-period)).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.getChatlistUpdates.html
     *
     * @param Type\InputChatlist|array $chatlist The folder
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Chatlists\ChatlistUpdates
     */
    public function getChatlistUpdates(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ChatlistUpdates
    {
        $_args = ['chatlist' => $chatlist];

        return Hydrator::object($this->mp->chatlists->getChatlistUpdates(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ChatlistUpdates::class);
    }

    /**
     * Join channels and supergroups recently added to a [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.joinChatlistUpdates.html
     *
     * @param Type\InputChatlist|array $chatlist The folder
     * @param list<Type\InputPeer>|null $peers List of new chats to join, fetched using
     *     [chatlists.getChatlistUpdates](https://docs.madelineproto.xyz/API_docs/methods/chatlists.getChatlistUpdates.html)
     *     and filtered as specified in the [documentation
     *     »](https://core.telegram.org/api/folders#shared-folders).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function joinChatlistUpdates(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        array|null $peers = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['chatlist' => $chatlist];
        if ($peers !== null) {
            $_args['peers'] = $peers;
        }

        return Hydrator::object($this->mp->chatlists->joinChatlistUpdates(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Dismiss new pending peers recently added to a [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.hideChatlistUpdates.html
     *
     * @param Type\InputChatlist|array $chatlist The folder
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function hideChatlistUpdates(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        array $_extra = [],
    ): bool
    {
        $_args = ['chatlist' => $chatlist];

        return (bool) $this->mp->chatlists->hideChatlistUpdates(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Returns identifiers of pinned or always included chats from a chat folder imported using a
     *     [chat folder deep link »](https://core.telegram.org/api/links#chat-folder-links), which are
     *     suggested to be left when the chat folder is deleted.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.getLeaveChatlistSuggestions.html
     *
     * @param Type\InputChatlist|array $chatlist Folder ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\Peer>
     */
    public function getLeaveChatlistSuggestions(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        array $_extra = [],
    ): array
    {
        $_args = ['chatlist' => $chatlist];

        return Hydrator::list($this->mp->chatlists->getLeaveChatlistSuggestions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class);
    }

    /**
     * Delete a folder imported using a [chat folder deep link
     *     »](https://core.telegram.org/api/links#chat-folder-links)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/chatlists.leaveChatlist.html
     *
     * @param Type\InputChatlist|array $chatlist Folder ID
     * @param list<Type\InputPeer>|null $peers Also leave the specified channels and groups
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function leaveChatlist(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist|array $chatlist,
        array|null $peers = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['chatlist' => $chatlist];
        if ($peers !== null) {
            $_args['peers'] = $peers;
        }

        return Hydrator::object($this->mp->chatlists->leaveChatlist(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }
}
