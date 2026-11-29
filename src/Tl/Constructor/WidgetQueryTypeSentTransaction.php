<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * widgetQueryTypeSentTransaction attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/widgetQueryTypeSentTransaction.html
 *
 * @param Type\UserWallet $wallet
 * @param string $msg_hash
 */
final readonly class WidgetQueryTypeSentTransaction implements \Bazzastyle\BazzaUserBot\Tl\Type\WidgetQueryType
{
    use ConstructorTrait;

    public const TL = 'widgetQueryTypeSentTransaction';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\UserWallet $wallet,
        public string $msg_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            wallet: Hydrator::object($data['wallet'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\UserWallet::class),
            msg_hash: (string) ($data['msg_hash'] ?? ''),
        );
    }
}
