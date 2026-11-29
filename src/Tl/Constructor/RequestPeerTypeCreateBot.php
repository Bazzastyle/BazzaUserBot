<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * requestPeerTypeCreateBot attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requestPeerTypeCreateBot.html
 *
 * @param bool $bot_managed
 * @param string|null $suggested_name
 * @param string|null $suggested_username
 */
final readonly class RequestPeerTypeCreateBot implements \Bazzastyle\BazzaUserBot\Tl\Type\RequestPeerType
{
    use ConstructorTrait;

    public const TL = 'requestPeerTypeCreateBot';
    public const FLAG_TRUE = ['bot_managed'];

    public function __construct(
        public bool $bot_managed = false,
        public ?string $suggested_name = null,
        public ?string $suggested_username = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_managed: (bool) ($data['bot_managed'] ?? false),
            suggested_name: isset($data['suggested_name']) ? (string) $data['suggested_name'] : null,
            suggested_username: isset($data['suggested_username']) ? (string) $data['suggested_username'] : null,
        );
    }
}
