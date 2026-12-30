<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Agent;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * agent.models attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/agent.models.html
 *
 * @param list<Type\Agent\Model> $models
 * @param string|null $next_offset
 */
final readonly class Models implements \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Models
{
    use ConstructorTrait;

    public const TL = 'agent.models';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $models,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            models: Hydrator::list($data['models'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Model::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
