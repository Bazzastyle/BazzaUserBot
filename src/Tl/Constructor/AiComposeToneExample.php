<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * aiComposeToneExample attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/aiComposeToneExample.html
 *
 * @param Type\TextWithEntities $from
 * @param Type\TextWithEntities $to
 */
final readonly class AiComposeToneExample implements \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeToneExample
{
    use ConstructorTrait;

    public const TL = 'aiComposeToneExample';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $from,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $to,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            from: Hydrator::object($data['from'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            to: Hydrator::object($data['to'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
        );
    }
}
