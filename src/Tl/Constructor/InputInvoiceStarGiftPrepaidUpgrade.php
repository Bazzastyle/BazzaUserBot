<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Separately prepay for the upgrade of a gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceStarGiftPrepaidUpgrade.html
 *
 * @param Type\InputPeer $peer The peer that owns the gift.
 * @param string $hash The upgrade hash from
 *     [messageActionStarGift](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGift.html).`prepaid_upgrade_hash`
 *     or
 *     [savedStarGift](https://docs.madelineproto.xyz/API_docs/constructors/savedStarGift.html).`prepaid_upgrade_hash`.
 */
final readonly class InputInvoiceStarGiftPrepaidUpgrade implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceStarGiftPrepaidUpgrade';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public string $hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            hash: (string) ($data['hash'] ?? ''),
        );
    }
}
