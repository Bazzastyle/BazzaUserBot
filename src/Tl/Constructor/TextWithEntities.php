<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Styled text with message entities
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/textWithEntities.html
 *
 * @param string $text Text
 * @param list<Type\MessageEntity> $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 */
final readonly class TextWithEntities implements \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities
{
    use ConstructorTrait;

    public const TL = 'textWithEntities';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $text,
        public array $entities,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: (string) ($data['text'] ?? ''),
            entities: Hydrator::list($data['entities'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class),
        );
    }
}
