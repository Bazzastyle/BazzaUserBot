<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inlineButtonTypeSwitchInline attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineButtonTypeSwitchInline.html
 *
 * @param string $query
 * @param bool $same_peer
 * @param list<Type\InlineQueryPeerType>|null $peer_types
 */
final readonly class InlineButtonTypeSwitchInline implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType
{
    use ConstructorTrait;

    public const TL = 'inlineButtonTypeSwitchInline';
    public const FLAG_TRUE = ['same_peer'];

    public function __construct(
        public string $query,
        public bool $same_peer = false,
        public ?array $peer_types = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query: (string) ($data['query'] ?? ''),
            same_peer: (bool) ($data['same_peer'] ?? false),
            peer_types: isset($data['peer_types']) ? Hydrator::list($data['peer_types'], \Bazzastyle\BazzaUserBot\Tl\Type\InlineQueryPeerType::class) : null,
        );
    }
}
