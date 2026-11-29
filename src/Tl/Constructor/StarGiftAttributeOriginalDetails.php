<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about the sender, receiver and message attached to the original gift », before it was
 *     upgraded to a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeOriginalDetails.html
 *
 * @param Type\Peer $recipient_id Original receiver of the gift.
 * @param int $date When was the gift sent.
 * @param Type\Peer|null $sender_id Original sender of the gift, absent if the gift was private.
 * @param Type\TextWithEntities|null $message Original message attached to the gift, if present.
 */
final readonly class StarGiftAttributeOriginalDetails implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttribute
{
    use ConstructorTrait;

    public const TL = 'starGiftAttributeOriginalDetails';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $recipient_id,
        public int $date,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $sender_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            recipient_id: Hydrator::object($data['recipient_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            sender_id: isset($data['sender_id']) ? Hydrator::object($data['sender_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
