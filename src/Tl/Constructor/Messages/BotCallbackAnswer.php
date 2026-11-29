<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Callback answer sent by the bot in response to a button press
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.botCallbackAnswer.html
 *
 * @param int $cache_time For how long should this answer be cached
 * @param bool $alert Whether an alert should be shown to the user instead of a toast notification
 * @param bool $has_url Whether an URL is present
 * @param bool $native_ui Whether to show games in WebView or in native UI.
 * @param string|null $message Alert to show
 * @param string|null $url URL to open
 */
final readonly class BotCallbackAnswer implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotCallbackAnswer
{
    use ConstructorTrait;

    public const TL = 'messages.botCallbackAnswer';
    public const FLAG_TRUE = ['alert', 'has_url', 'native_ui'];

    public function __construct(
        public int $cache_time,
        public bool $alert = false,
        public bool $has_url = false,
        public bool $native_ui = false,
        public ?string $message = null,
        public ?string $url = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            cache_time: (int) ($data['cache_time'] ?? 0),
            alert: (bool) ($data['alert'] ?? false),
            has_url: (bool) ($data['has_url'] ?? false),
            native_ui: (bool) ($data['native_ui'] ?? false),
            message: isset($data['message']) ? (string) $data['message'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
        );
    }
}
