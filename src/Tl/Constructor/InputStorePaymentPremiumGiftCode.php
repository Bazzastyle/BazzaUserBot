<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to gift Telegram Premium subscriptions only to some specific subscribers of a
 *     channel/supergroup or to some of our contacts, see here » for more info on giveaways and gifts.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentPremiumGiftCode.html
 *
 * @param list<Type\InputUser> $users The users that will receive the [Telegram
 *     Premium](https://core.telegram.org/api/premium) subscriptions.
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Total price in the smallest units of the currency (integer, not float/double).
 *     For example, for a price of `US$ 1.45` pass `amount = 145`. See the exp
 *     parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param Type\InputPeer|null $boost_peer If set, the gifts will be sent on behalf of a
 *     channel/supergroup we are an admin of, which will also
 *     assign some [boosts](https://core.telegram.org/api/boost)
 *     to it. Otherwise, the gift will be sent directly from the
 *     currently logged in user, and we will gain some extra
 *     [boost slots](https://core.telegram.org/api/boost). See
 *     [here »](https://core.telegram.org/api/giveaways) for
 *     more info on giveaways and gifts.
 * @param Type\TextWithEntities|null $message Message attached with the gift
 */
final readonly class InputStorePaymentPremiumGiftCode implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose
{
    use ConstructorTrait;

    public const TL = 'inputStorePaymentPremiumGiftCode';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $users,
        public string $currency,
        public int $amount,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $boost_peer = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            boost_peer: isset($data['boost_peer']) ? Hydrator::object($data['boost_peer'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class) : null,
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
