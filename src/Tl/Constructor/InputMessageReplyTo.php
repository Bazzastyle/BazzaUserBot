<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message to which the specified message replies to
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMessageReplyTo.html
 *
 * @param int $id ID of the message that replies to the message we need
 */
final readonly class InputMessageReplyTo implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMessage
{
    use ConstructorTrait;

    public const TL = 'inputMessageReplyTo';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
        );
    }
}
