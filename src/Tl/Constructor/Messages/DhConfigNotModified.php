<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Configuring parameters did not change.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.dhConfigNotModified.html
 *
 * @param string $random Random sequence of bytes of assigned length
 */
final readonly class DhConfigNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DhConfig
{
    use ConstructorTrait;

    public const TL = 'messages.dhConfigNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $random,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            random: (string) ($data['random'] ?? ''),
        );
    }
}
