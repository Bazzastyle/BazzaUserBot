<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Error.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/error.html
 *
 * @param int $code Error code
 * @param string $text Message
 */
final readonly class Error implements \Bazzastyle\BazzaUserBot\Tl\Type\Error
{
    use ConstructorTrait;

    public const TL = 'error';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $code,
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (int) ($data['code'] ?? 0),
            text: (string) ($data['text'] ?? ''),
        );
    }
}
