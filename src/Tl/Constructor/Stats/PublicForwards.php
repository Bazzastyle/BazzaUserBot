<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stats;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about the forwards of a story as a message to public chats and reposts by public
 *     channels.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stats.publicForwards.html
 *
 * @param int $count Total number of results
 * @param list<Type\PublicForward> $forwards Info about the forwards of a story.
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param string|null $next_offset Offset used for
 *     [pagination](https://core.telegram.org/api/offsets).
 */
final readonly class PublicForwards implements \Bazzastyle\BazzaUserBot\Tl\Type\Stats\PublicForwards
{
    use ConstructorTrait;

    public const TL = 'stats.publicForwards';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $forwards,
        public array $chats,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            forwards: Hydrator::list($data['forwards'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PublicForward::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
