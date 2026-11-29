<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageMediaWidget attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaWidget.html
 *
 * @param int $width
 * @param int $height
 * @param string $payload
 * @param bool $is_copy
 * @param bool $can_query
 * @param bool $background_query
 * @param string|null $public_data
 * @param int|null $public_data_hash
 * @param string|null $chat_data
 * @param int|null $widget_id
 */
final readonly class MessageMediaWidget implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaWidget';
    public const FLAG_TRUE = ['is_copy', 'can_query', 'background_query'];

    public function __construct(
        public int $width,
        public int $height,
        public string $payload,
        public bool $is_copy = false,
        public bool $can_query = false,
        public bool $background_query = false,
        public ?string $public_data = null,
        public ?int $public_data_hash = null,
        public ?string $chat_data = null,
        public ?int $widget_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            width: (int) ($data['width'] ?? 0),
            height: (int) ($data['height'] ?? 0),
            payload: (string) ($data['payload'] ?? ''),
            is_copy: (bool) ($data['is_copy'] ?? false),
            can_query: (bool) ($data['can_query'] ?? false),
            background_query: (bool) ($data['background_query'] ?? false),
            public_data: isset($data['public_data']) ? (string) $data['public_data'] : null,
            public_data_hash: isset($data['public_data_hash']) ? (int) $data['public_data_hash'] : null,
            chat_data: isset($data['chat_data']) ? (string) $data['chat_data'] : null,
            widget_id: isset($data['widget_id']) ? (int) $data['widget_id'] : null,
        );
    }
}
