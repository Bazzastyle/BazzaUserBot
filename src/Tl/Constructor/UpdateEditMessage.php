<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A message was edited
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateEditMessage.html
 *
 * @param Type\Message $message The new edited message
 * @param int $pts [PTS](https://core.telegram.org/api/updates)
 * @param int $pts_count [PTS count](https://core.telegram.org/api/updates)
 */
final readonly class UpdateEditMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateEditMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
        public int $pts,
        public int $pts_count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
        );
    }
}
