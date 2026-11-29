<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Disallow only certain users
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/privacyValueDisallowUsers.html
 *
 * @param list<int> $users Disallowed users
 */
final readonly class PrivacyValueDisallowUsers implements \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyRule
{
    use ConstructorTrait;

    public const TL = 'privacyValueDisallowUsers';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users: (array) Hydrator::deep($data['users'] ?? []),
        );
    }
}
