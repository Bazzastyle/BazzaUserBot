<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputMediaWidgetId attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaWidgetId.html
 *
 * @param int $widget_id
 * @param string|null $chat_data
 */
final readonly class InputMediaWidgetId implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaWidgetId';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $widget_id,
        public ?string $chat_data = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            widget_id: (int) ($data['widget_id'] ?? 0),
            chat_data: isset($data['chat_data']) ? (string) $data['chat_data'] : null,
        );
    }
}
