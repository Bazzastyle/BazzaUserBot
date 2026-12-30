<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputFeedPostText attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputFeedPostText.html
 *
 * @param Type\TextWithEntities $text
 */
final readonly class InputFeedPostText implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFeedPost
{
    use ConstructorTrait;

    public const TL = 'inputFeedPostText';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
        );
    }
}
