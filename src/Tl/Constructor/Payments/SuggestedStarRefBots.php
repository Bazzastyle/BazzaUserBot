<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A list of suggested mini apps with available affiliate programs
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.suggestedStarRefBots.html
 *
 * @param int $count Total number of results (for pagination)
 * @param list<Type\StarRefProgram> $suggested_bots Suggested affiliate programs (full or partial
 *     list to be fetched using pagination)
 * @param list<Type\User> $users Peers mentioned in `suggested_bots`
 * @param string|null $next_offset Next offset for
 *     [pagination](https://core.telegram.org/api/offsets)
 */
final readonly class SuggestedStarRefBots implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SuggestedStarRefBots
{
    use ConstructorTrait;

    public const TL = 'payments.suggestedStarRefBots';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $suggested_bots,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            suggested_bots: Hydrator::list($data['suggested_bots'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarRefProgram::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
