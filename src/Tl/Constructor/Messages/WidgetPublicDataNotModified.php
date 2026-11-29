<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.widgetPublicDataNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.widgetPublicDataNotModified.html
 *
 * @param int $period
 */
final readonly class WidgetPublicDataNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WidgetPublicData
{
    use ConstructorTrait;

    public const TL = 'messages.widgetPublicDataNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $period,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            period: (int) ($data['period'] ?? 0),
        );
    }
}
