<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * passkey attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/passkey.html
 *
 * @param string $id
 * @param string $name
 * @param int $date
 * @param int|null $software_emoji_id
 * @param int|null $last_usage_date
 */
final readonly class Passkey implements \Bazzastyle\BazzaUserBot\Tl\Type\Passkey
{
    use ConstructorTrait;

    public const TL = 'passkey';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $name,
        public int $date,
        public ?int $software_emoji_id = null,
        public ?int $last_usage_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            date: (int) ($data['date'] ?? 0),
            software_emoji_id: isset($data['software_emoji_id']) ? (int) $data['software_emoji_id'] : null,
            last_usage_date: isset($data['last_usage_date']) ? (int) $data['last_usage_date'] : null,
        );
    }
}
