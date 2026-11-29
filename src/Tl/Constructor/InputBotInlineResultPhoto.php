<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Photo
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineResultPhoto.html
 *
 * @param string $id Result ID
 * @param string $type Result type (see [bot API
 *     docs](https://core.telegram.org/bots/api#inlinequeryresult))
 * @param Type\InputPhoto $photo Photo to send
 * @param Type\InputBotInlineMessage $send_message Message to send when the result is selected
 */
final readonly class InputBotInlineResultPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineResult
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineResultPhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $type,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto $photo,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage $send_message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto::class),
            send_message: Hydrator::object($data['send_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage::class),
        );
    }
}
