<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Restriction reason.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/restrictionReason.html
 *
 * @param string $platform Platform identifier (ios, android, wp, all, etc.), can be concatenated
 *     with a dash as separator (`android-ios`, `ios-wp`, etc)
 * @param string $reason Restriction reason (`porno`, `terms`, etc.). Ignore this restriction reason
 *     if it is contained in the [ignore_restriction_reasons
 *     »](https://core.telegram.org/api/config#ignore-restriction-reasons) client
 *     configuration parameter.
 * @param string $text Error message to be shown to the user
 */
final readonly class RestrictionReason implements \Bazzastyle\BazzaUserBot\Tl\Type\RestrictionReason
{
    use ConstructorTrait;

    public const TL = 'restrictionReason';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $platform,
        public string $reason,
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            platform: (string) ($data['platform'] ?? ''),
            reason: (string) ($data['reason'] ?? ''),
            text: (string) ($data['text'] ?? ''),
        );
    }
}
