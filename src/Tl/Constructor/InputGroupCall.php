<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Points to a specific group call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputGroupCall.html
 *
 * @param int $id Group call ID
 * @param int $access_hash Group call access hash
 */
final readonly class InputGroupCall implements \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall
{
    use ConstructorTrait;

    public const TL = 'inputGroupCall';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
