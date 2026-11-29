<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inlineButtonTypeCallback attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineButtonTypeCallback.html
 *
 * @param string $data
 * @param bool $requires_password
 */
final readonly class InlineButtonTypeCallback implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType
{
    use ConstructorTrait;

    public const TL = 'inlineButtonTypeCallback';
    public const FLAG_TRUE = ['requires_password'];

    public function __construct(
        public string $data,
        public bool $requires_password = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            data: (string) ($data['data'] ?? ''),
            requires_password: (bool) ($data['requires_password'] ?? false),
        );
    }
}
