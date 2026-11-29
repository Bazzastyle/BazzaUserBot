<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Custom action (most likely not supported by the current layer, an upgrade might be needed)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionCustomAction.html
 *
 * @param string $message Action message
 */
final readonly class MessageActionCustomAction implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionCustomAction';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
        );
    }
}
