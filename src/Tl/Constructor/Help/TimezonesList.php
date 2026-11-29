<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Timezone information that may be used elsewhere in the API, such as to set Telegram Business
 *     opening hours ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.timezonesList.html
 *
 * @param list<Type\Timezone> $timezones Timezones
 * @param int $hash
 */
final readonly class TimezonesList implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\TimezonesList
{
    use ConstructorTrait;

    public const TL = 'help.timezonesList';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $timezones,
        public int $hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            timezones: Hydrator::list($data['timezones'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Timezone::class),
            hash: (int) ($data['hash'] ?? 0),
        );
    }
}
