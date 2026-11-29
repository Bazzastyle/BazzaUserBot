<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Group profile changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChatEditPhoto.html
 *
 * @param Type\Photo $photo New group profile photo
 */
final readonly class MessageActionChatEditPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChatEditPhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
        );
    }
}
