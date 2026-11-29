<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * groupCallMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/groupCallMessage.html
 *
 * @param int $id
 * @param Type\Peer $from_id
 * @param int $date
 * @param Type\TextWithEntities $message
 * @param bool $from_admin
 * @param int|null $paid_message_stars
 */
final readonly class GroupCallMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallMessage
{
    use ConstructorTrait;

    public const TL = 'groupCallMessage';
    public const FLAG_TRUE = ['from_admin'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message,
        public bool $from_admin = false,
        public ?int $paid_message_stars = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            from_id: Hydrator::object($data['from_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            from_admin: (bool) ($data['from_admin'] ?? false),
            paid_message_stars: isset($data['paid_message_stars']) ? (int) $data['paid_message_stars'] : null,
        );
    }
}
