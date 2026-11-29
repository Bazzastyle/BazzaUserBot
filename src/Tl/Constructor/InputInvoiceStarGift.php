<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to buy a Telegram Star Gift, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceStarGift.html
 *
 * @param Type\InputPeer $peer Receiver of the gift.
 * @param int $gift_id Identifier of the gift, from
 *     [starGift](https://docs.madelineproto.xyz/API_docs/constructors/starGift.html).`id`
 * @param bool $hide_name If set, your name will be hidden if the destination user decides to
 *     display the gift on their profile (they will still see that you sent the
 *     gift)
 * @param bool $include_upgrade Also pay for an eventual upgrade of the gift to a [collectible gift
 *     »](https://core.telegram.org/api/gifts#collectible-gifts).
 * @param Type\TextWithEntities|null $message Optional message, attached with the gift. The maximum
 *     length for this field is specified in the
 *     [stargifts_message_length_max client configuration
 *     value
 *     »](https://core.telegram.org/api/config#stargifts-message-length-max).
 */
final readonly class InputInvoiceStarGift implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceStarGift';
    public const FLAG_TRUE = ['hide_name', 'include_upgrade'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $gift_id,
        public bool $hide_name = false,
        public bool $include_upgrade = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            gift_id: (int) ($data['gift_id'] ?? 0),
            hide_name: (bool) ($data['hide_name'] ?? false),
            include_upgrade: (bool) ($data['include_upgrade'] ?? false),
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
