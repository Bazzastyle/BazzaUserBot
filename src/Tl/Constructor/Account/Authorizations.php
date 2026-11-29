<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Logged-in sessions
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.authorizations.html
 *
 * @param int $authorization_ttl_days Time-to-live of session
 * @param list<Type\Authorization> $authorizations Logged-in sessions
 */
final readonly class Authorizations implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\Authorizations
{
    use ConstructorTrait;

    public const TL = 'account.authorizations';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $authorization_ttl_days,
        public array $authorizations,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            authorization_ttl_days: (int) ($data['authorization_ttl_days'] ?? 0),
            authorizations: Hydrator::list($data['authorizations'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Authorization::class),
        );
    }
}
