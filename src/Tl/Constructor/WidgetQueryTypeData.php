<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * widgetQueryTypeData attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/widgetQueryTypeData.html
 *
 * @param bool $with_wallet
 */
final readonly class WidgetQueryTypeData implements \Bazzastyle\BazzaUserBot\Tl\Type\WidgetQueryType
{
    use ConstructorTrait;

    public const TL = 'widgetQueryTypeData';
    public const FLAG_TRUE = ['with_wallet'];

    public function __construct(
        public bool $with_wallet = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            with_wallet: (bool) ($data['with_wallet'] ?? false),
        );
    }
}
