<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about an MTProxy used to connect.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputClientProxy.html
 *
 * @param string $address Proxy address
 * @param int $port Proxy port
 */
final readonly class InputClientProxy implements \Bazzastyle\BazzaUserBot\Tl\Type\InputClientProxy
{
    use ConstructorTrait;

    public const TL = 'inputClientProxy';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $address,
        public int $port,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            address: (string) ($data['address'] ?? ''),
            port: (int) ($data['port'] ?? 0),
        );
    }
}
