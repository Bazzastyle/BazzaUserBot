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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyValueDisallowUsers.html
 *
 * @param list<Type\InputUser> $users Users to disallow
 */
final readonly class InputPrivacyValueDisallowUsers implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyRule
{
    use ConstructorTrait;

    public const TL = 'inputPrivacyValueDisallowUsers';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class),
        );
    }
}
