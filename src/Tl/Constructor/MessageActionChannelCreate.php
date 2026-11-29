<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The channel was created
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChannelCreate.html
 *
 * @param string $title Original channel/supergroup title
 */
final readonly class MessageActionChannelCreate implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChannelCreate';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
        );
    }
}
