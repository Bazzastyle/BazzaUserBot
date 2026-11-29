<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateBotGuestChatQuery attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotGuestChatQuery.html
 *
 * @param int $query_id
 * @param Type\Message $message
 * @param int $qts
 * @param list<Type\Message>|null $reference_messages
 */
final readonly class UpdateBotGuestChatQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotGuestChatQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
        public int $qts,
        public ?array $reference_messages = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            qts: (int) ($data['qts'] ?? 0),
            reference_messages: isset($data['reference_messages']) ? Hydrator::list($data['reference_messages'], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class) : null,
        );
    }
}
