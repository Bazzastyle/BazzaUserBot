<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Translated text with entities
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.translateResult.html
 *
 * @param list<Type\TextWithEntities> $result Text+[entities](https://core.telegram.org/api/entities),
 *     for each input message.
 */
final readonly class TranslateResult implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranslatedText
{
    use ConstructorTrait;

    public const TL = 'messages.translateResult';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $result,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            result: Hydrator::list($data['result'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
        );
    }
}
