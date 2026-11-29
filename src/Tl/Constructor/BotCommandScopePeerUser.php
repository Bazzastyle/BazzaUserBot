<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The specified bot commands will be valid only for a specific user in the specified group or
 *     supergroup.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botCommandScopePeerUser.html
 *
 * @param Type\InputPeer $peer The chat
 * @param Type\InputUser $user_id The user
 */
final readonly class BotCommandScopePeerUser implements \Bazzastyle\BazzaUserBot\Tl\Type\BotCommandScope
{
    use ConstructorTrait;

    public const TL = 'botCommandScopePeerUser';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputUser $user_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            user_id: Hydrator::object($data['user_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class),
        );
    }
}
