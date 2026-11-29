<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains information about a direct link Mini App
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.botApp.html
 *
 * @param Type\BotApp $app Bot app information
 * @param bool $inactive Whether the web app was never used by the user, and confirmation must be
 *     asked from the user before opening it.
 * @param bool $request_write_access The bot is asking permission to send messages to the user: if
 *     the user agrees, set the `write_allowed` flag when invoking
 *     [messages.requestAppWebView](https://docs.madelineproto.xyz/API_docs/methods/messages.requestAppWebView.html).
 * @param bool $has_settings Deprecated flag, can be ignored.
 */
final readonly class BotApp implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotApp
{
    use ConstructorTrait;

    public const TL = 'messages.botApp';
    public const FLAG_TRUE = ['inactive', 'request_write_access', 'has_settings'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\BotApp $app,
        public bool $inactive = false,
        public bool $request_write_access = false,
        public bool $has_settings = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            app: Hydrator::object($data['app'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BotApp::class),
            inactive: (bool) ($data['inactive'] ?? false),
            request_write_access: (bool) ($data['request_write_access'] ?? false),
            has_settings: (bool) ($data['has_settings'] ?? false),
        );
    }
}
