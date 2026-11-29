<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Peer type: private chat with a bot.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineQueryPeerTypeBotPM.html
 */
final readonly class InlineQueryPeerTypeBotPM implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineQueryPeerType
{
    use ConstructorTrait;

    public const TL = 'inlineQueryPeerTypeBotPM';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
