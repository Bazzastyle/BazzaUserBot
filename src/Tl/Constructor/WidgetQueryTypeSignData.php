<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * widgetQueryTypeSignData attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/widgetQueryTypeSignData.html
 *
 * @param Type\UserWallet $wallet
 * @param Type\DataJSON $sign_data
 */
final readonly class WidgetQueryTypeSignData implements \Bazzastyle\BazzaUserBot\Tl\Type\WidgetQueryType
{
    use ConstructorTrait;

    public const TL = 'widgetQueryTypeSignData';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\UserWallet $wallet,
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $sign_data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            wallet: Hydrator::object($data['wallet'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\UserWallet::class),
            sign_data: Hydrator::object($data['sign_data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
        );
    }
}
