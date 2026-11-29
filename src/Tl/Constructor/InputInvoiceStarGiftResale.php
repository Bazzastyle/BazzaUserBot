<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to buy a collectible gift currently up on resale, see here for more info on the full flow.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceStarGiftResale.html
 *
 * @param string $slug Slug of the gift to buy.
 * @param Type\InputPeer $to_id The receiver of the gift.
 * @param bool $ton Buy the gift using TON.
 * @param bool $show_name
 * @param Type\TextWithEntities|null $message
 */
final readonly class InputInvoiceStarGiftResale implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceStarGiftResale';
    public const FLAG_TRUE = ['ton', 'show_name'];

    public function __construct(
        public string $slug,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $to_id,
        public bool $ton = false,
        public bool $show_name = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
            to_id: Hydrator::object($data['to_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            ton: (bool) ($data['ton'] ?? false),
            show_name: (bool) ($data['show_name'] ?? false),
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
