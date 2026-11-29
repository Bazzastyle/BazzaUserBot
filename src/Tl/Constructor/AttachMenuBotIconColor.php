<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an attachment menu icon color for bot mini apps »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/attachMenuBotIconColor.html
 *
 * @param string $name One of the following values: `light_icon` - Color of the attachment menu icon
 *     (light mode) `light_text` - Color of the attachment menu label, once selected
 *     (light mode) `dark_icon` - Color of the attachment menu icon (dark mode)
 *     `dark_text` - Color of the attachment menu label, once selected (dark mode)
 * @param int $color Color in RGB24 format
 */
final readonly class AttachMenuBotIconColor implements \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBotIconColor
{
    use ConstructorTrait;

    public const TL = 'attachMenuBotIconColor';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $name,
        public int $color,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            color: (int) ($data['color'] ?? 0),
        );
    }
}
