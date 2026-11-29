<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.nftItem attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.nftItem.html
 *
 * @param string $address
 * @param string $owner_address
 * @param string $index
 * @param string|null $collection_address
 * @param string|null $name
 * @param string|null $description
 * @param Type\WebDocument|null $image
 * @param Type\WebDocument|null $image_small
 * @param Type\WebDocument|null $content_url
 * @param Type\WebDocument|null $lottie
 * @param list<Type\Wallet\NftAttribute>|null $attributes
 * @param Type\DataJSON|null $extra
 * @param Type\StarGift|null $gift
 */
final readonly class NftItem implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItem
{
    use ConstructorTrait;

    public const TL = 'wallet.nftItem';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $address,
        public string $owner_address,
        public string $index,
        public ?string $collection_address = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $image = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $image_small = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $content_url = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $lottie = null,
        public ?array $attributes = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $extra = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            address: (string) ($data['address'] ?? ''),
            owner_address: (string) ($data['owner_address'] ?? ''),
            index: (string) ($data['index'] ?? ''),
            collection_address: isset($data['collection_address']) ? (string) $data['collection_address'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            image: isset($data['image']) ? Hydrator::object($data['image'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            image_small: isset($data['image_small']) ? Hydrator::object($data['image_small'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            content_url: isset($data['content_url']) ? Hydrator::object($data['content_url'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            lottie: isset($data['lottie']) ? Hydrator::object($data['lottie'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            attributes: isset($data['attributes']) ? Hydrator::list($data['attributes'], \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftAttribute::class) : null,
            extra: isset($data['extra']) ? Hydrator::object($data['extra'], \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class) : null,
            gift: isset($data['gift']) ? Hydrator::object($data['gift'], \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class) : null,
        );
    }
}
