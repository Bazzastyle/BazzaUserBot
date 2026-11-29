<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputPasskeyResponseLogin attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPasskeyResponseLogin.html
 *
 * @param Type\DataJSON $client_data
 * @param string $authenticator_data
 * @param string $signature
 * @param string $user_handle
 */
final readonly class InputPasskeyResponseLogin implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPasskeyResponse
{
    use ConstructorTrait;

    public const TL = 'inputPasskeyResponseLogin';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $client_data,
        public string $authenticator_data,
        public string $signature,
        public string $user_handle,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            client_data: Hydrator::object($data['client_data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            authenticator_data: (string) ($data['authenticator_data'] ?? ''),
            signature: (string) ($data['signature'] ?? ''),
            user_handle: (string) ($data['user_handle'] ?? ''),
        );
    }
}
