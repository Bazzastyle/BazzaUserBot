<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a fact-check » created by an independent fact-checker.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/factCheck.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param bool $need_check If set, the `country`/`text` fields will **not** be set, and the fact
 *     check must be fetched manually by the client (if it isn't already cached
 *     with the key specified in `hash`) using bundled
 *     [messages.getFactCheck](https://docs.madelineproto.xyz/API_docs/methods/messages.getFactCheck.html)
 *     requests, when the message with the factcheck scrolls into view.
 * @param string|null $country A two-letter ISO 3166-1 alpha-2 country code of the country for which
 *     the fact-check should be shown.
 * @param Type\TextWithEntities|null $text The fact-check.
 */
final readonly class FactCheck implements \Bazzastyle\BazzaUserBot\Tl\Type\FactCheck
{
    use ConstructorTrait;

    public const TL = 'factCheck';
    public const FLAG_TRUE = ['need_check'];

    public function __construct(
        public int $hash,
        public bool $need_check = false,
        public ?string $country = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $text = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            need_check: (bool) ($data['need_check'] ?? false),
            country: isset($data['country']) ? (string) $data['country'] : null,
            text: isset($data['text']) ? Hydrator::object($data['text'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
