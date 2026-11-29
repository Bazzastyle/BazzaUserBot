<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.translatedRichMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.translatedRichMessage.html
 *
 * @param list<Type\RichMessage> $result
 */
final readonly class TranslatedRichMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranslatedRichMessage
{
    use ConstructorTrait;

    public const TL = 'messages.translatedRichMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $result,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            result: Hydrator::list($data['result'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage::class),
        );
    }
}
