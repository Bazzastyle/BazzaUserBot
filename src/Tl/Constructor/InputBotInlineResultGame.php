<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Game
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineResultGame.html
 *
 * @param string $id Result ID
 * @param string $short_name Game short name
 * @param Type\InputBotInlineMessage $send_message Message to send when the result is selected
 */
final readonly class InputBotInlineResultGame implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineResult
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineResultGame';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $short_name,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage $send_message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            short_name: (string) ($data['short_name'] ?? ''),
            send_message: Hydrator::object($data['send_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage::class),
        );
    }
}
