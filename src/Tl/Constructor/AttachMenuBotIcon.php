<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an attachment menu icon for bot mini apps »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/attachMenuBotIcon.html
 *
 * @param string $name One of the following values: note that animated icons must be played when the
 *     user clicks on the button, activating the bot mini app. `default_static` -
 *     Default attachment menu icon in SVG format `placeholder_static` - Default
 *     placeholder for opened Web Apps in SVG format `ios_static` - Attachment menu
 *     icon in SVG format for the official iOS app `ios_animated` - Animated
 *     attachment menu icon in TGS format for the official iOS app
 *     `android_animated` - Animated attachment menu icon in TGS format for the
 *     official Android app `macos_animated` - Animated attachment menu icon in TGS
 *     format for the official native Mac OS app `ios_side_menu_static` - Side menu
 *     icon in PNG format for the official iOS app `android_side_menu_static` - Side
 *     menu icon in SVG format for the official android app `macos_side_menu_static`
 *     - Side menu icon in PNG format for the official native Mac OS app
 * @param Type\Document $icon The actual icon file.
 * @param list<Type\AttachMenuBotIconColor>|null $colors Attachment menu icon colors.
 */
final readonly class AttachMenuBotIcon implements \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBotIcon
{
    use ConstructorTrait;

    public const TL = 'attachMenuBotIcon';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $name,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $icon,
        public ?array $colors = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            icon: Hydrator::object($data['icon'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            colors: isset($data['colors']) ? Hydrator::list($data['colors'], \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBotIconColor::class) : null,
        );
    }
}
