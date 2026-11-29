<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionSuggestBirthday attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSuggestBirthday.html
 *
 * @param Type\Birthday $birthday
 */
final readonly class MessageActionSuggestBirthday implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSuggestBirthday';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Birthday $birthday,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            birthday: Hydrator::object($data['birthday'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Birthday::class),
        );
    }
}
