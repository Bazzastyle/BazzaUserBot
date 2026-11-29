<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Return only phone calls
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMessagesFilterPhoneCalls.html
 *
 * @param bool $missed Return only missed phone calls
 */
final readonly class InputMessagesFilterPhoneCalls implements \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter
{
    use ConstructorTrait;

    public const TL = 'inputMessagesFilterPhoneCalls';
    public const FLAG_TRUE = ['missed'];

    public function __construct(
        public bool $missed = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            missed: (bool) ($data['missed'] ?? false),
        );
    }
}
