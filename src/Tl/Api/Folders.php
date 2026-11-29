<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "folders" (layer 234), tipizzati. Wrapper di $api->folders->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Folders
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Edit peers in [peer folder](https://core.telegram.org/api/folders#peer-folders)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/folders.editPeerFolders.html
     *
     * @param list<Type\InputFolderPeer>|null $folder_peers New peer list
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editPeerFolders(
        array|null $folder_peers = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($folder_peers !== null) {
            $_args['folder_peers'] = $folder_peers;
        }

        return Hydrator::object($this->mp->folders->editPeerFolders(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }
}
