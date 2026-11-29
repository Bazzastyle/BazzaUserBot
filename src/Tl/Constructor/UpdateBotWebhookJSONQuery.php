<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new incoming query; for bots only
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotWebhookJSONQuery.html
 *
 * @param int $query_id Query identifier
 * @param Type\DataJSON $data Query data
 * @param int $timeout Query timeout
 */
final readonly class UpdateBotWebhookJSONQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotWebhookJSONQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $data,
        public int $timeout,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            data: Hydrator::object($data['data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            timeout: (int) ($data['timeout'] ?? 0),
        );
    }
}
