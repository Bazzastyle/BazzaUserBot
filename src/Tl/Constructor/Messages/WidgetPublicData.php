<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.widgetPublicData attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.widgetPublicData.html
 *
 * @param int $hash
 * @param string $data
 * @param int $period
 */
final readonly class WidgetPublicData implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WidgetPublicData
{
    use ConstructorTrait;

    public const TL = 'messages.widgetPublicData';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public string $data,
        public int $period,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            data: (string) ($data['data'] ?? ''),
            period: (int) ($data['period'] ?? 0),
        );
    }
}
