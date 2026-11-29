<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Bots;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Popular Main Mini Apps, to be used in the apps tab of global search ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/bots.popularAppBots.html
 *
 * @param list<Type\User> $users The bots associated to each [Main Mini App, see here
 *     »](https://core.telegram.org/api/bots/webapps#main-mini-apps) for
 *     more info.
 * @param string|null $next_offset Offset for [pagination](https://core.telegram.org/api/offsets).
 */
final readonly class PopularAppBots implements \Bazzastyle\BazzaUserBot\Tl\Type\Bots\PopularAppBots
{
    use ConstructorTrait;

    public const TL = 'bots.popularAppBots';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
