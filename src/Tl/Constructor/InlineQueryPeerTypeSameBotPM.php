<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Peer type: private chat with the bot itself
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineQueryPeerTypeSameBotPM.html
 */
final readonly class InlineQueryPeerTypeSameBotPM implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineQueryPeerType
{
    use ConstructorTrait;

    public const TL = 'inlineQueryPeerTypeSameBotPM';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
