<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This object contains information about an incoming shipping query.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotShippingQuery.html
 *
 * @param int $query_id Unique query identifier
 * @param int $user_id User who sent the query
 * @param string $payload Bot specified invoice payload
 * @param Type\PostAddress $shipping_address User specified shipping address
 */
final readonly class UpdateBotShippingQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotShippingQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public int $user_id,
        public string $payload,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PostAddress $shipping_address,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            payload: (string) ($data['payload'] ?? ''),
            shipping_address: Hydrator::object($data['shipping_address'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PostAddress::class),
        );
    }
}
