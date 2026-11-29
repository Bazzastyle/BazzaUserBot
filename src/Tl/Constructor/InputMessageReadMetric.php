<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputMessageReadMetric attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMessageReadMetric.html
 *
 * @param int $msg_id
 * @param int $view_id
 * @param int $time_in_view_ms
 * @param int $active_time_in_view_ms
 * @param int $height_to_viewport_ratio_permille
 * @param int $seen_range_ratio_permille
 */
final readonly class InputMessageReadMetric implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMessageReadMetric
{
    use ConstructorTrait;

    public const TL = 'inputMessageReadMetric';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $msg_id,
        public int $view_id,
        public int $time_in_view_ms,
        public int $active_time_in_view_ms,
        public int $height_to_viewport_ratio_permille,
        public int $seen_range_ratio_permille,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            msg_id: (int) ($data['msg_id'] ?? 0),
            view_id: (int) ($data['view_id'] ?? 0),
            time_in_view_ms: (int) ($data['time_in_view_ms'] ?? 0),
            active_time_in_view_ms: (int) ($data['active_time_in_view_ms'] ?? 0),
            height_to_viewport_ratio_permille: (int) ($data['height_to_viewport_ratio_permille'] ?? 0),
            seen_range_ratio_permille: (int) ($data['seen_range_ratio_permille'] ?? 0),
        );
    }
}
