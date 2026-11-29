<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of chats with auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.chats.html
 *
 * @param list<Type\Chat> $chats List of chats
 */
final readonly class Chats implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
{
    use ConstructorTrait;

    public const TL = 'messages.chats';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $chats,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
        );
    }
}
