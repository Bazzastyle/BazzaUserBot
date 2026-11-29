<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel statistics graph
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsGraph.html
 *
 * @param Type\DataJSON $json Statistics data
 * @param string|null $zoom_token Zoom token
 */
final readonly class StatsGraph implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph
{
    use ConstructorTrait;

    public const TL = 'statsGraph';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $json,
        public ?string $zoom_token = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            json: Hydrator::object($data['json'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            zoom_token: isset($data['zoom_token']) ? (string) $data['zoom_token'] : null,
        );
    }
}
