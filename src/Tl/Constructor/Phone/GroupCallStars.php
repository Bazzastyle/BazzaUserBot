<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Phone;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * phone.groupCallStars attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phone.groupCallStars.html
 *
 * @param int $total_stars
 * @param list<Type\GroupCallDonor> $top_donors
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 */
final readonly class GroupCallStars implements \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStars
{
    use ConstructorTrait;

    public const TL = 'phone.groupCallStars';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $total_stars,
        public array $top_donors,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            total_stars: (int) ($data['total_stars'] ?? 0),
            top_donors: Hydrator::list($data['top_donors'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallDonor::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
