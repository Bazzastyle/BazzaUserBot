<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The specified bot commands will be valid only in a specific dialog.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botCommandScopePeer.html
 *
 * @param Type\InputPeer $peer The dialog
 */
final readonly class BotCommandScopePeer implements \Bazzastyle\BazzaUserBot\Tl\Type\BotCommandScope
{
    use ConstructorTrait;

    public const TL = 'botCommandScopePeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
        );
    }
}
