<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Shortened constructor containing info on one outgoing message to a contact (the destination chat
 *     has to be extracted from the method call that returned this object).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateShortSentMessage.html
 *
 * @param int $id ID of the sent message
 * @param int $pts [PTS](https://core.telegram.org/api/updates)
 * @param int $pts_count [PTS count](https://core.telegram.org/api/updates)
 * @param int $date [date](https://core.telegram.org/api/updates)
 * @param bool $out Whether the message is outgoing
 * @param Type\MessageMedia|null $media Attached media
 * @param list<Type\MessageEntity>|null $entities [Entities](https://core.telegram.org/api/entities)
 *     for styled text
 * @param int|null $ttl_period Time To Live of the message, once message.date+message.ttl_period ===
 *     time(), the message will be deleted on the server, and must be
 *     deleted locally as well.
 */
final readonly class UpdateShortSentMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates
{
    use ConstructorTrait;

    public const TL = 'updateShortSentMessage';
    public const FLAG_TRUE = ['out'];

    public function __construct(
        public int $id,
        public int $pts,
        public int $pts_count,
        public int $date,
        public bool $out = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media = null,
        public ?array $entities = null,
        public ?int $ttl_period = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            out: (bool) ($data['out'] ?? false),
            media: isset($data['media']) ? Hydrator::object($data['media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
        );
    }
}
