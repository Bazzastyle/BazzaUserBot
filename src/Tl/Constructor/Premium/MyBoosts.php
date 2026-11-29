<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Premium;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A list of peers we are currently boosting, and how many boost slots we have left.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/premium.myBoosts.html
 *
 * @param list<Type\MyBoost> $my_boosts Info about boosted peers and remaining boost slots.
 * @param list<Type\Chat> $chats Referenced chats
 * @param list<Type\User> $users Referenced users
 */
final readonly class MyBoosts implements \Bazzastyle\BazzaUserBot\Tl\Type\Premium\MyBoosts
{
    use ConstructorTrait;

    public const TL = 'premium.myBoosts';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $my_boosts,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            my_boosts: Hydrator::list($data['my_boosts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MyBoost::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
