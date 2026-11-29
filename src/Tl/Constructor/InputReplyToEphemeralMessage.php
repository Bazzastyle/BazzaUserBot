<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputReplyToEphemeralMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputReplyToEphemeralMessage.html
 *
 * @param int $id
 */
final readonly class InputReplyToEphemeralMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo
{
    use ConstructorTrait;

    public const TL = 'inputReplyToEphemeralMessage';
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
