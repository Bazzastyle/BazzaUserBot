<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Result of a query to an inline bot
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.botResults.html
 *
 * @param int $query_id Query ID
 * @param list<Type\BotInlineResult> $results The results
 * @param int $cache_time Caching validity of the results
 * @param list<Type\User> $users Users mentioned in the results
 * @param bool $gallery Whether the result is a picture gallery
 * @param string|null $next_offset The next offset to use when navigating through results
 * @param Type\InlineBotSwitchPM|null $switch_pm Shown as a button on top of the remaining inline
 *     result list; if clicked, redirects the user to a
 *     private chat with the bot with the specified start
 *     parameter.
 * @param Type\InlineBotWebView|null $switch_webview Shown as a button on top of the remaining
 *     inline result list; if clicked, opens the
 *     specified [inline mode mini
 *     app](https://core.telegram.org/api/bots/webapps#inline-mode-mini-apps).
 */
final readonly class BotResults implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotResults
{
    use ConstructorTrait;

    public const TL = 'messages.botResults';
    public const FLAG_TRUE = ['gallery'];

    public function __construct(
        public int $query_id,
        public array $results,
        public int $cache_time,
        public array $users,
        public bool $gallery = false,
        public ?string $next_offset = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InlineBotSwitchPM $switch_pm = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InlineBotWebView $switch_webview = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            results: Hydrator::list($data['results'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineResult::class),
            cache_time: (int) ($data['cache_time'] ?? 0),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            gallery: (bool) ($data['gallery'] ?? false),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
            switch_pm: isset($data['switch_pm']) ? Hydrator::object($data['switch_pm'], \Bazzastyle\BazzaUserBot\Tl\Type\InlineBotSwitchPM::class) : null,
            switch_webview: isset($data['switch_webview']) ? Hydrator::object($data['switch_webview'], \Bazzastyle\BazzaUserBot\Tl\Type\InlineBotWebView::class) : null,
        );
    }
}
