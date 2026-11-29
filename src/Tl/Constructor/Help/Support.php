<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info on support user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.support.html
 *
 * @param string $phone_number Phone number
 * @param Type\User $user User
 */
final readonly class Support implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\Support
{
    use ConstructorTrait;

    public const TL = 'help.support';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $phone_number,
        public \Bazzastyle\BazzaUserBot\Tl\Type\User $user,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone_number: (string) ($data['phone_number'] ?? ''),
            user: Hydrator::object($data['user'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
