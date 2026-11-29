<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Web authorizations
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.webAuthorizations.html
 *
 * @param list<Type\WebAuthorization> $authorizations Web authorization list
 * @param list<Type\User> $users Users
 */
final readonly class WebAuthorizations implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebAuthorizations
{
    use ConstructorTrait;

    public const TL = 'account.webAuthorizations';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $authorizations,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            authorizations: Hydrator::list($data['authorizations'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\WebAuthorization::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
