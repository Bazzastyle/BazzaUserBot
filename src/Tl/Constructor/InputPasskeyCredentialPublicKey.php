<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputPasskeyCredentialPublicKey attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPasskeyCredentialPublicKey.html
 *
 * @param string $id
 * @param string $raw_id
 * @param Type\InputPasskeyResponse $response
 */
final readonly class InputPasskeyCredentialPublicKey implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPasskeyCredential
{
    use ConstructorTrait;

    public const TL = 'inputPasskeyCredentialPublicKey';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $raw_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPasskeyResponse $response,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            raw_id: (string) ($data['raw_id'] ?? ''),
            response: Hydrator::object($data['response'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPasskeyResponse::class),
        );
    }
}
