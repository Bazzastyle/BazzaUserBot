<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used by bots for fetching information about the message that originated a callback query
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMessageCallbackQuery.html
 *
 * @param int $id Message ID
 * @param int $query_id Callback query ID
 */
final readonly class InputMessageCallbackQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMessage
{
    use ConstructorTrait;

    public const TL = 'inputMessageCallbackQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $query_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            query_id: (int) ($data['query_id'] ?? 0),
        );
    }
}
