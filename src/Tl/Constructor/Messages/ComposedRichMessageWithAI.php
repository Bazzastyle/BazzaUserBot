<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.composedRichMessageWithAI attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.composedRichMessageWithAI.html
 *
 * @param Type\RichMessage $result
 */
final readonly class ComposedRichMessageWithAI implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ComposedRichMessageWithAI
{
    use ConstructorTrait;

    public const TL = 'messages.composedRichMessageWithAI';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage $result,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            result: Hydrator::object($data['result'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage::class),
        );
    }
}
