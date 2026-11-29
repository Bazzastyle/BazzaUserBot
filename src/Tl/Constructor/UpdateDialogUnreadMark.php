<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The manual unread mark of a chat was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDialogUnreadMark.html
 *
 * @param Type\DialogPeer $peer The dialog
 * @param bool $unread Was the chat marked or unmarked as read
 * @param Type\Peer|null $saved_peer_id If set, the mark is related to the specified [monoforum
 *     topic ID »](https://core.telegram.org/api/monoforum).
 */
final readonly class UpdateDialogUnreadMark implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDialogUnreadMark';
    public const FLAG_TRUE = ['unread'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DialogPeer $peer,
        public bool $unread = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_peer_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DialogPeer::class),
            unread: (bool) ($data['unread'] ?? false),
            saved_peer_id: isset($data['saved_peer_id']) ? Hydrator::object($data['saved_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
