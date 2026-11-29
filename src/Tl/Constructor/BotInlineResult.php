<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Generic result
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botInlineResult.html
 *
 * @param string $id Result ID
 * @param string $type Result type (see [bot API
 *     docs](https://core.telegram.org/bots/api#inlinequeryresult))
 * @param Type\BotInlineMessage $send_message Message to send
 * @param string|null $title Result title
 * @param string|null $description Result description
 * @param string|null $url URL of article or webpage
 * @param Type\WebDocument|null $thumb Thumbnail for the result
 * @param Type\WebDocument|null $content Content of the result
 */
final readonly class BotInlineResult implements \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineResult
{
    use ConstructorTrait;

    public const TL = 'botInlineResult';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $type,
        public \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineMessage $send_message,
        public ?string $title = null,
        public ?string $description = null,
        public ?string $url = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $thumb = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $content = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            send_message: Hydrator::object($data['send_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineMessage::class),
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
            thumb: isset($data['thumb']) ? Hydrator::object($data['thumb'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            content: isset($data['content']) ? Hydrator::object($data['content'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
        );
    }
}
