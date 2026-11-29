<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Privacy rules
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.privacyRules.html
 *
 * @param list<Type\PrivacyRule> $rules Privacy rules
 * @param list<Type\Chat> $chats Chats to which the rules apply
 * @param list<Type\User> $users Users to which the rules apply
 */
final readonly class PrivacyRules implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\PrivacyRules
{
    use ConstructorTrait;

    public const TL = 'account.privacyRules';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $rules,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            rules: Hydrator::list($data['rules'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyRule::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
