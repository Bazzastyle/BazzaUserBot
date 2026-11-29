<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Document (media of any type except for photos)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineResultDocument.html
 *
 * @param string $id Result ID
 * @param string $type Result type (see [bot API
 *     docs](https://core.telegram.org/bots/api#inlinequeryresult))
 * @param Type\InputDocument $document Document to send
 * @param Type\InputBotInlineMessage $send_message Message to send when the result is selected
 * @param string|null $title Result title
 * @param string|null $description Result description
 */
final readonly class InputBotInlineResultDocument implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineResult
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineResultDocument';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $type,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $document,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage $send_message,
        public ?string $title = null,
        public ?string $description = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class),
            send_message: Hydrator::object($data['send_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage::class),
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
        );
    }
}
