<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.card attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.card.html
 *
 * @param string $address
 * @param int $balance
 * @param list<Type\Wallet\CardSticker>|null $stickers
 * @param Type\Wallet\NftItem|null $bg_nft_item
 * @param int|null $staked_balance
 * @param int|null $monthly_profit
 */
final readonly class Card implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Card
{
    use ConstructorTrait;

    public const TL = 'wallet.card';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $address,
        public int $balance,
        public ?array $stickers = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItem $bg_nft_item = null,
        public ?int $staked_balance = null,
        public ?int $monthly_profit = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            address: (string) ($data['address'] ?? ''),
            balance: (int) ($data['balance'] ?? 0),
            stickers: isset($data['stickers']) ? Hydrator::list($data['stickers'], \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\CardSticker::class) : null,
            bg_nft_item: isset($data['bg_nft_item']) ? Hydrator::object($data['bg_nft_item'], \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItem::class) : null,
            staked_balance: isset($data['staked_balance']) ? (int) $data['staked_balance'] : null,
            monthly_profit: isset($data['monthly_profit']) ? (int) $data['monthly_profit'] : null,
        );
    }
}
