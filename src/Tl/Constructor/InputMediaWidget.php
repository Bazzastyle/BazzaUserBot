<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputMediaWidget attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaWidget.html
 *
 * @param int $width
 * @param int $height
 * @param string $html
 * @param bool $allow_queries
 * @param bool $shared_widget
 * @param string|null $public_data
 * @param string|null $chat_data
 */
final readonly class InputMediaWidget implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaWidget';
    public const FLAG_TRUE = ['allow_queries', 'shared_widget'];

    public function __construct(
        public int $width,
        public int $height,
        public string $html,
        public bool $allow_queries = false,
        public bool $shared_widget = false,
        public ?string $public_data = null,
        public ?string $chat_data = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            width: (int) ($data['width'] ?? 0),
            height: (int) ($data['height'] ?? 0),
            html: (string) ($data['html'] ?? ''),
            allow_queries: (bool) ($data['allow_queries'] ?? false),
            shared_widget: (bool) ($data['shared_widget'] ?? false),
            public_data: isset($data['public_data']) ? (string) $data['public_data'] : null,
            chat_data: isset($data['chat_data']) ? (string) $data['chat_data'] : null,
        );
    }
}
