<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.composedMessageWithAI attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.composedMessageWithAI.html
 *
 * @param Type\TextWithEntities $result_text
 * @param Type\TextWithEntities|null $diff_text
 */
final readonly class ComposedMessageWithAI implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ComposedMessageWithAI
{
    use ConstructorTrait;

    public const TL = 'messages.composedMessageWithAI';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $result_text,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $diff_text = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            result_text: Hydrator::object($data['result_text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            diff_text: isset($data['diff_text']) ? Hydrator::object($data['diff_text'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
