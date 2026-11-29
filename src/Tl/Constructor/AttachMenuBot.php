<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a bot mini app that can be launched from the attachment/side menu »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/attachMenuBot.html
 *
 * @param int $bot_id Bot ID
 * @param string $short_name Attachment menu item name
 * @param list<Type\AttachMenuBotIcon> $icons List of platform-specific static icons and animations
 *     to use for the attachment menu button
 * @param bool $inactive If set, before launching the mini app the client should ask the user to add
 *     the mini app to the attachment/side menu, and only if the user accepts,
 *     after invoking
 *     [messages.toggleBotInAttachMenu](https://docs.madelineproto.xyz/API_docs/methods/messages.toggleBotInAttachMenu.html)
 *     the app should be opened.
 * @param bool $has_settings Deprecated flag, can be ignored.
 * @param bool $request_write_access Whether the bot would like to send messages to the user.
 * @param bool $show_in_attach_menu Whether, when installed, an attachment menu entry should be
 *     shown for the Mini App.
 * @param bool $show_in_side_menu Whether, when installed, an entry in the main view side menu
 *     should be shown for the Mini App.
 * @param bool $side_menu_disclaimer_needed If `inactive` if set and the user hasn't previously
 *     accepted the third-party mini apps [Terms of
 *     Service](https://telegram.org/tos/mini-apps) for this
 *     bot, when showing the mini app installation prompt, an
 *     additional mandatory checkbox to accept the [mini apps
 *     TOS](https://telegram.org/tos/mini-apps) and a
 *     disclaimer indicating that this Mini App is not
 *     affiliated to Telegram should be shown.
 * @param list<Type\AttachMenuPeerType>|null $peer_types List of dialog types where this attachment
 *     menu entry should be shown
 */
final readonly class AttachMenuBot implements \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBot
{
    use ConstructorTrait;

    public const TL = 'attachMenuBot';
    public const FLAG_TRUE = ['inactive', 'has_settings', 'request_write_access', 'show_in_attach_menu', 'show_in_side_menu', 'side_menu_disclaimer_needed'];

    public function __construct(
        public int $bot_id,
        public string $short_name,
        public array $icons,
        public bool $inactive = false,
        public bool $has_settings = false,
        public bool $request_write_access = false,
        public bool $show_in_attach_menu = false,
        public bool $show_in_side_menu = false,
        public bool $side_menu_disclaimer_needed = false,
        public ?array $peer_types = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            short_name: (string) ($data['short_name'] ?? ''),
            icons: Hydrator::list($data['icons'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBotIcon::class),
            inactive: (bool) ($data['inactive'] ?? false),
            has_settings: (bool) ($data['has_settings'] ?? false),
            request_write_access: (bool) ($data['request_write_access'] ?? false),
            show_in_attach_menu: (bool) ($data['show_in_attach_menu'] ?? false),
            show_in_side_menu: (bool) ($data['show_in_side_menu'] ?? false),
            side_menu_disclaimer_needed: (bool) ($data['side_menu_disclaimer_needed'] ?? false),
            peer_types: isset($data['peer_types']) ? Hydrator::list($data['peer_types'], \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuPeerType::class) : null,
        );
    }
}
