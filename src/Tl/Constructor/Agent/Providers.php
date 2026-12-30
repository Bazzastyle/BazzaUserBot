<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Agent;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * agent.providers attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/agent.providers.html
 *
 * @param int $hash
 * @param list<Type\Agent\Provider> $providers
 */
final readonly class Providers implements \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Providers
{
    use ConstructorTrait;

    public const TL = 'agent.providers';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $providers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            providers: Hydrator::list($data['providers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Provider::class),
        );
    }
}
