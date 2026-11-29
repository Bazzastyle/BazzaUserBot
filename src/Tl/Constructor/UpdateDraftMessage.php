<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Notifies a change of a message draft.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDraftMessage.html
 *
 * @param Type\Peer $peer The peer to which the draft is associated
 * @param Type\DraftMessage $draft The draft
 * @param int|null $top_msg_id ID of the [forum
 *     topic](https://core.telegram.org/api/forum#forum-topics) to which the
 *     draft is associated
 * @param Type\Peer|null $saved_peer_id If set, the draft is related to the specified [monoforum
 *     topic ID »](https://core.telegram.org/api/monoforum).
 */
final readonly class UpdateDraftMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDraftMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage $draft,
        public ?int $top_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_peer_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            draft: Hydrator::object($data['draft'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage::class),
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
            saved_peer_id: isset($data['saved_peer_id']) ? Hydrator::object($data['saved_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
