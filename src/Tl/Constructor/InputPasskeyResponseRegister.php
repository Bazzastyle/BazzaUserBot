<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputPasskeyResponseRegister attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPasskeyResponseRegister.html
 *
 * @param Type\DataJSON $client_data
 * @param string $attestation_data
 */
final readonly class InputPasskeyResponseRegister implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPasskeyResponse
{
    use ConstructorTrait;

    public const TL = 'inputPasskeyResponseRegister';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $client_data,
        public string $attestation_data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            client_data: Hydrator::object($data['client_data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            attestation_data: (string) ($data['attestation_data'] ?? ''),
        );
    }
}
