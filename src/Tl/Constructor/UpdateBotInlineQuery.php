<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An incoming inline query
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotInlineQuery.html
 *
 * @param int $query_id Query ID
 * @param int $user_id User that sent the query
 * @param string $query Text of query
 * @param string $offset Offset to navigate through results
 * @param Type\GeoPoint|null $geo Attached geolocation
 * @param Type\InlineQueryPeerType|null $peer_type Type of the chat from which the inline query was
 *     sent.
 */
final readonly class UpdateBotInlineQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotInlineQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public int $user_id,
        public string $query,
        public string $offset,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint $geo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InlineQueryPeerType $peer_type = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            query: (string) ($data['query'] ?? ''),
            offset: (string) ($data['offset'] ?? ''),
            geo: isset($data['geo']) ? Hydrator::object($data['geo'], \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint::class) : null,
            peer_type: isset($data['peer_type']) ? Hydrator::object($data['peer_type'], \Bazzastyle\BazzaUserBot\Tl\Type\InlineQueryPeerType::class) : null,
        );
    }
}
