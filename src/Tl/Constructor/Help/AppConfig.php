<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains various client configuration parameters
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.appConfig.html
 *
 * @param int $hash
 * @param Type\JSONValue $config [Client configuration
 *     parameters](https://core.telegram.org/api/config#client-configuration)
 */
final readonly class AppConfig implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\AppConfig
{
    use ConstructorTrait;

    public const TL = 'help.appConfig';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue $config,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            config: Hydrator::object($data['config'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue::class),
        );
    }
}
