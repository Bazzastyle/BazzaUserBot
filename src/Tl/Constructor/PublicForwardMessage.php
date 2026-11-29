<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a forward of a story as a message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/publicForwardMessage.html
 *
 * @param Type\Message $message Info about the message with the reposted story.
 */
final readonly class PublicForwardMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\PublicForward
{
    use ConstructorTrait;

    public const TL = 'publicForwardMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
        );
    }
}
