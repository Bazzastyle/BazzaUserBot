<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * We have given the bot permission to send us direct messages.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionBotAllowed.html
 *
 * @param bool $attach_menu We have authorized the bot to send us messages by installing the bot's
 *     [attachment menu](https://core.telegram.org/api/bots/attach).
 * @param bool $from_request We have allowed the bot to send us messages using
 *     [bots.allowSendMessage
 *     »](https://docs.madelineproto.xyz/API_docs/methods/bots.allowSendMessage.html).
 * @param string|null $domain We have authorized the bot to send us messages by logging into a
 *     website via [Telegram Login
 *     »](https://core.telegram.org/widgets/login); this field contains the
 *     domain name of the website on which the user has logged in.
 * @param Type\BotApp|null $app We have authorized the bot to send us messages by opening the
 *     specified [bot mini
 *     app](https://core.telegram.org/api/bots/webapps).
 */
final readonly class MessageActionBotAllowed implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionBotAllowed';
    public const FLAG_TRUE = ['attach_menu', 'from_request'];

    public function __construct(
        public bool $attach_menu = false,
        public bool $from_request = false,
        public ?string $domain = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotApp $app = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            attach_menu: (bool) ($data['attach_menu'] ?? false),
            from_request: (bool) ($data['from_request'] ?? false),
            domain: isset($data['domain']) ? (string) $data['domain'] : null,
            app: isset($data['app']) ? Hydrator::object($data['app'], \Bazzastyle\BazzaUserBot\Tl\Type\BotApp::class) : null,
        );
    }
}
