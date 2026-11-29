<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Bots;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * bots.accessSettings attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/bots.accessSettings.html
 *
 * @param bool $restricted
 * @param list<Type\User>|null $add_users
 */
final readonly class AccessSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Bots\AccessSettings
{
    use ConstructorTrait;

    public const TL = 'bots.accessSettings';
    public const FLAG_TRUE = ['restricted'];

    public function __construct(
        public bool $restricted = false,
        public ?array $add_users = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            restricted: (bool) ($data['restricted'] ?? false),
            add_users: isset($data['add_users']) ? Hydrator::list($data['add_users'], \Bazzastyle\BazzaUserBot\Tl\Type\User::class) : null,
        );
    }
}
