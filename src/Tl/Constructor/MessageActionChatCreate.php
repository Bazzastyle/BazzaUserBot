<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Group created
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChatCreate.html
 *
 * @param string $title Group name
 * @param list<int> $users List of group members
 */
final readonly class MessageActionChatCreate implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChatCreate';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            users: (array) Hydrator::deep($data['users'] ?? []),
        );
    }
}
