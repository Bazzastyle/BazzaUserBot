<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An inline bot result
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineResult.html
 *
 * @param string $id ID of result
 * @param string $type Result type (see [bot API
 *     docs](https://core.telegram.org/bots/api#inlinequeryresult))
 * @param Type\InputBotInlineMessage $send_message Message to send when the result is selected
 * @param string|null $title Result title
 * @param string|null $description Result description
 * @param string|null $url URL of result
 * @param Type\InputWebDocument|null $thumb Thumbnail for result
 * @param Type\InputWebDocument|null $content Result contents
 */
final readonly class InputBotInlineResult implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineResult
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineResult';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $type,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage $send_message,
        public ?string $title = null,
        public ?string $description = null,
        public ?string $url = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputWebDocument $thumb = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputWebDocument $content = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            send_message: Hydrator::object($data['send_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage::class),
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
            thumb: isset($data['thumb']) ? Hydrator::object($data['thumb'], \Bazzastyle\BazzaUserBot\Tl\Type\InputWebDocument::class) : null,
            content: isset($data['content']) ? Hydrator::object($data['content'], \Bazzastyle\BazzaUserBot\Tl\Type\InputWebDocument::class) : null,
        );
    }
}
