<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty draft
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/draftMessageEmpty.html
 *
 * @param int|null $date When was the draft last updated
 * @param Type\InputAiComposeStyle|null $ai_style
 */
final readonly class DraftMessageEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage
{
    use ConstructorTrait;

    public const TL = 'draftMessageEmpty';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $date = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeStyle $ai_style = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: isset($data['date']) ? (int) $data['date'] : null,
            ai_style: isset($data['ai_style']) ? Hydrator::object($data['ai_style'], \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeStyle::class) : null,
        );
    }
}
