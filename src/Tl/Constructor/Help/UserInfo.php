<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Internal use
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.userInfo.html
 *
 * @param string $message Info
 * @param list<Type\MessageEntity> $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param string $author Author
 * @param int $date Date
 */
final readonly class UserInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\UserInfo
{
    use ConstructorTrait;

    public const TL = 'help.userInfo';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $message,
        public array $entities,
        public string $author,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
            entities: Hydrator::list($data['entities'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class),
            author: (string) ($data['author'] ?? ''),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
