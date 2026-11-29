<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateNewBotConnection attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateNewBotConnection.html
 *
 * @param int $bot_id
 * @param bool $confirmed
 * @param int|null $date
 * @param string|null $device
 * @param string|null $location
 */
final readonly class UpdateNewBotConnection implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateNewBotConnection';
    public const FLAG_TRUE = ['confirmed'];

    public function __construct(
        public int $bot_id,
        public bool $confirmed = false,
        public ?int $date = null,
        public ?string $device = null,
        public ?string $location = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            confirmed: (bool) ($data['confirmed'] ?? false),
            date: isset($data['date']) ? (int) $data['date'] : null,
            device: isset($data['device']) ? (string) $data['device'] : null,
            location: isset($data['location']) ? (string) $data['location'] : null,
        );
    }
}
