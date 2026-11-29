<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an issue with the front side of a document. The error is considered resolved when the
 *     file with the front side of the document changes.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureValueErrorFrontSide.html
 *
 * @param Type\SecureValueType $type One of
 *     [secureValueTypePassport](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypePassport.html),
 *     [secureValueTypeDriverLicense](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeDriverLicense.html),
 *     [secureValueTypeIdentityCard](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeIdentityCard.html),
 *     [secureValueTypeInternalPassport](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeInternalPassport.html)
 * @param string $file_hash File hash
 * @param string $text Error message
 */
final readonly class SecureValueErrorFrontSide implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueError
{
    use ConstructorTrait;

    public const TL = 'secureValueErrorFrontSide';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public string $file_hash,
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            file_hash: (string) ($data['file_hash'] ?? ''),
            text: (string) ($data['text'] ?? ''),
        );
    }
}
