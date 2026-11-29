<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Payment credentials
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPaymentCredentials.html
 *
 * @param Type\DataJSON $data Payment credentials
 * @param bool $save Save payment credential for future use
 */
final readonly class InputPaymentCredentials implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPaymentCredentials
{
    use ConstructorTrait;

    public const TL = 'inputPaymentCredentials';
    public const FLAG_TRUE = ['save'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $data,
        public bool $save = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            data: Hydrator::object($data['data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            save: (bool) ($data['save'] ?? false),
        );
    }
}
