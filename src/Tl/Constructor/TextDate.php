<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * textDate attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/textDate.html
 *
 * @param Type\RichText $text
 * @param int $date
 * @param bool $relative
 * @param bool $short_time
 * @param bool $long_time
 * @param bool $short_date
 * @param bool $long_date
 * @param bool $day_of_week
 */
final readonly class TextDate implements \Bazzastyle\BazzaUserBot\Tl\Type\RichText
{
    use ConstructorTrait;

    public const TL = 'textDate';
    public const FLAG_TRUE = ['relative', 'short_time', 'long_time', 'short_date', 'long_date', 'day_of_week'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
        public int $date,
        public bool $relative = false,
        public bool $short_time = false,
        public bool $long_time = false,
        public bool $short_date = false,
        public bool $long_date = false,
        public bool $day_of_week = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            date: (int) ($data['date'] ?? 0),
            relative: (bool) ($data['relative'] ?? false),
            short_time: (bool) ($data['short_time'] ?? false),
            long_time: (bool) ($data['long_time'] ?? false),
            short_date: (bool) ($data['short_date'] ?? false),
            long_date: (bool) ($data['long_date'] ?? false),
            day_of_week: (bool) ($data['day_of_week'] ?? false),
        );
    }
}
