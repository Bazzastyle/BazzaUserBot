<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputPollAnswer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPollAnswer.html
 *
 * @param Type\TextWithEntities $text
 * @param Type\InputMedia|null $media
 */
final readonly class InputPollAnswer implements \Bazzastyle\BazzaUserBot\Tl\Type\PollAnswer
{
    use ConstructorTrait;

    public const TL = 'inputPollAnswer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $text,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputMedia $media = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            media: isset($data['media']) ? Hydrator::object($data['media'], \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia::class) : null,
        );
    }
}
