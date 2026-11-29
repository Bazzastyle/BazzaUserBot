<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Premium;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of boosts that were applied to a peer by multiple users.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/premium.boostsList.html
 *
 * @param int $count Total number of results
 * @param list<Type\Boost> $boosts [Boosts](https://core.telegram.org/api/boost)
 * @param list<Type\User> $users Mentioned users
 * @param string|null $next_offset Offset that can be used for
 *     [pagination](https://core.telegram.org/api/offsets).
 */
final readonly class BoostsList implements \Bazzastyle\BazzaUserBot\Tl\Type\Premium\BoostsList
{
    use ConstructorTrait;

    public const TL = 'premium.boostsList';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $boosts,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            boosts: Hydrator::list($data['boosts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Boost::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
