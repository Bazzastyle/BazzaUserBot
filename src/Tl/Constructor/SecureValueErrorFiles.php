<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an issue with a list of scans. The error is considered resolved when the list of files
 *     containing the scans changes.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureValueErrorFiles.html
 *
 * @param Type\SecureValueType $type One of
 *     [secureValueTypeUtilityBill](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeUtilityBill.html),
 *     [secureValueTypeBankStatement](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeBankStatement.html),
 *     [secureValueTypeRentalAgreement](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeRentalAgreement.html),
 *     [secureValueTypePassportRegistration](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypePassportRegistration.html),
 *     [secureValueTypeTemporaryRegistration](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeTemporaryRegistration.html)
 * @param list<string> $file_hash File hash
 * @param string $text Error message
 */
final readonly class SecureValueErrorFiles implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueError
{
    use ConstructorTrait;

    public const TL = 'secureValueErrorFiles';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public array $file_hash,
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            file_hash: (array) Hydrator::deep($data['file_hash'] ?? []),
            text: (string) ($data['text'] ?? ''),
        );
    }
}
