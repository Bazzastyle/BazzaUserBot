<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A possible answer of a poll
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pollAnswer.html
 *
 * @param Type\TextWithEntities $text Textual representation of the answer (only
 *     [Premium](https://core.telegram.org/api/premium) users can use
 *     [custom emoji
 *     entities](https://core.telegram.org/api/custom-emoji) here).
 * @param string $option The param that has to be passed to
 *     [messages.sendVote](https://docs.madelineproto.xyz/API_docs/methods/messages.sendVote.html).
 * @param Type\MessageMedia|null $media
 * @param Type\Peer|null $added_by
 * @param int|null $date
 */
final readonly class PollAnswer implements \Bazzastyle\BazzaUserBot\Tl\Type\PollAnswer
{
    use ConstructorTrait;

    public const TL = 'pollAnswer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $text,
        public string $option,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $added_by = null,
        public ?int $date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            option: (string) ($data['option'] ?? ''),
            media: isset($data['media']) ? Hydrator::object($data['media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
            added_by: isset($data['added_by']) ? Hydrator::object($data['added_by'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            date: isset($data['date']) ? (int) $data['date'] : null,
        );
    }
}
