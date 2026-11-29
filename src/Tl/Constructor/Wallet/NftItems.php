<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.nftItems attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.nftItems.html
 *
 * @param list<Type\Wallet\NftItem> $items
 * @param string|null $next_offset
 */
final readonly class NftItems implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItems
{
    use ConstructorTrait;

    public const TL = 'wallet.nftItems';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $items,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            items: Hydrator::list($data['items'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItem::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
