<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * account.passkeys attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.passkeys.html
 *
 * @param list<Type\Passkey> $passkeys
 */
final readonly class Passkeys implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\Passkeys
{
    use ConstructorTrait;

    public const TL = 'account.passkeys';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $passkeys,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            passkeys: Hydrator::list($data['passkeys'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Passkey::class),
        );
    }
}
