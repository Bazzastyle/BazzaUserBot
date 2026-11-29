<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Aicompose;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * aicompose.tones attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/aicompose.tones.html
 *
 * @param int $hash
 * @param list<Type\AiComposeTone> $tones
 * @param list<Type\User> $users
 */
final readonly class Tones implements \Bazzastyle\BazzaUserBot\Tl\Type\Aicompose\Tones
{
    use ConstructorTrait;

    public const TL = 'aicompose.tones';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $tones,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            tones: Hydrator::list($data['tones'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeTone::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
