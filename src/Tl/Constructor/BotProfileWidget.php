<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * botProfileWidget attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botProfileWidget.html
 *
 * @param string $payload
 * @param bool $can_query
 * @param bool $background_query
 * @param string|null $public_data
 * @param int|null $public_data_hash
 * @param string|null $chat_data
 */
final readonly class BotProfileWidget implements \Bazzastyle\BazzaUserBot\Tl\Type\BotProfileWidget
{
    use ConstructorTrait;

    public const TL = 'botProfileWidget';
    public const FLAG_TRUE = ['can_query', 'background_query'];

    public function __construct(
        public string $payload,
        public bool $can_query = false,
        public bool $background_query = false,
        public ?string $public_data = null,
        public ?int $public_data_hash = null,
        public ?string $chat_data = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            payload: (string) ($data['payload'] ?? ''),
            can_query: (bool) ($data['can_query'] ?? false),
            background_query: (bool) ($data['background_query'] ?? false),
            public_data: isset($data['public_data']) ? (string) $data['public_data'] : null,
            public_data_hash: isset($data['public_data_hash']) ? (int) $data['public_data_hash'] : null,
            chat_data: isset($data['chat_data']) ? (string) $data['chat_data'] : null,
        );
    }
}
