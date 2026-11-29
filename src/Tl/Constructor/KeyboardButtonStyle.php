<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * keyboardButtonStyle attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonStyle.html
 *
 * @param bool $bg_primary
 * @param bool $bg_danger
 * @param bool $bg_success
 * @param int|null $icon
 */
final readonly class KeyboardButtonStyle implements \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardButtonStyle
{
    use ConstructorTrait;

    public const TL = 'keyboardButtonStyle';
    public const FLAG_TRUE = ['bg_primary', 'bg_danger', 'bg_success'];

    public function __construct(
        public bool $bg_primary = false,
        public bool $bg_danger = false,
        public bool $bg_success = false,
        public ?int $icon = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bg_primary: (bool) ($data['bg_primary'] ?? false),
            bg_danger: (bool) ($data['bg_danger'] ?? false),
            bg_success: (bool) ($data['bg_success'] ?? false),
            icon: isset($data['icon']) ? (int) $data['icon'] : null,
        );
    }
}
