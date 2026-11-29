<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The full list of usable animated message effects ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.availableEffects.html
 *
 * @param int $hash
 * @param list<Type\AvailableEffect> $effects Message effects
 * @param list<Type\Document> $documents Documents specified in the `effects` constructors.
 */
final readonly class AvailableEffects implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AvailableEffects
{
    use ConstructorTrait;

    public const TL = 'messages.availableEffects';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $effects,
        public array $documents,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            effects: Hydrator::list($data['effects'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\AvailableEffect::class),
            documents: Hydrator::list($data['documents'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
