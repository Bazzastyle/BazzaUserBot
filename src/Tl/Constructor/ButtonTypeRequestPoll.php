<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * buttonTypeRequestPoll attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/buttonTypeRequestPoll.html
 *
 * @param bool|null $quiz
 */
final readonly class ButtonTypeRequestPoll implements \Bazzastyle\BazzaUserBot\Tl\Type\ButtonType
{
    use ConstructorTrait;

    public const TL = 'buttonTypeRequestPoll';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?bool $quiz = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            quiz: isset($data['quiz']) ? (bool) $data['quiz'] : null,
        );
    }
}
