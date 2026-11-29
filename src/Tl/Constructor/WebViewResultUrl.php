<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains the webview URL with appropriate theme and user info parameters added
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webViewResultUrl.html
 *
 * @param string $url Webview URL to open
 * @param bool $fullsize If set, the app must be opened in fullsize mode instead of compact mode.
 * @param bool $fullscreen If set, the app must be opened in fullscreen
 * @param bool $same_origin
 * @param int|null $query_id Webview session ID (only returned by [inline button mini
 *     apps](https://core.telegram.org/api/bots/webapps#inline-button-mini-apps),
 *     [menu button mini
 *     apps](https://core.telegram.org/api/bots/webapps#menu-button-mini-apps),
 *     [attachment menu mini
 *     apps](https://core.telegram.org/api/bots/webapps#attachment-menu-mini-apps)).
 */
final readonly class WebViewResultUrl implements \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult
{
    use ConstructorTrait;

    public const TL = 'webViewResultUrl';
    public const FLAG_TRUE = ['fullsize', 'fullscreen', 'same_origin'];

    public function __construct(
        public string $url,
        public bool $fullsize = false,
        public bool $fullscreen = false,
        public bool $same_origin = false,
        public ?int $query_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            fullsize: (bool) ($data['fullsize'] ?? false),
            fullscreen: (bool) ($data['fullscreen'] ?? false),
            same_origin: (bool) ($data['same_origin'] ?? false),
            query_id: isset($data['query_id']) ? (int) $data['query_id'] : null,
        );
    }
}
