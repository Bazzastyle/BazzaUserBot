<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about the default value of the Time-To-Live setting, applied to all new chats.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/defaultHistoryTTL.html
 *
 * @param int $period Time-To-Live setting applied to all new chats.
 */
final readonly class DefaultHistoryTTL implements \Bazzastyle\BazzaUserBot\Tl\Type\DefaultHistoryTTL
{
    use ConstructorTrait;

    public const TL = 'defaultHistoryTTL';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $period,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            period: (int) ($data['period'] ?? 0),
        );
    }
}
