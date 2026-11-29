<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Secure value
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureValue.html
 *
 * @param Type\SecureValueType $type Secure [passport](https://core.telegram.org/passport) value
 *     type
 * @param string $hash Data hash
 * @param Type\SecureData|null $data Encrypted [Telegram
 *     Passport](https://core.telegram.org/passport) element data
 * @param Type\SecureFile|null $front_side Encrypted [passport](https://core.telegram.org/passport)
 *     file with the front side of the document
 * @param Type\SecureFile|null $reverse_side Encrypted
 *     [passport](https://core.telegram.org/passport) file
 *     with the reverse side of the document
 * @param Type\SecureFile|null $selfie Encrypted [passport](https://core.telegram.org/passport) file
 *     with a selfie of the user holding the document
 * @param list<Type\SecureFile>|null $translation Array of encrypted
 *     [passport](https://core.telegram.org/passport)
 *     files with translated versions of the provided
 *     documents
 * @param list<Type\SecureFile>|null $files Array of encrypted
 *     [passport](https://core.telegram.org/passport) files
 *     with photos the of the documents
 * @param Type\SecurePlainData|null $plain_data Plaintext verified
 *     [passport](https://core.telegram.org/passport) data
 */
final readonly class SecureValue implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureValue
{
    use ConstructorTrait;

    public const TL = 'secureValue';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public string $hash,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecureData $data = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecureFile $front_side = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecureFile $reverse_side = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecureFile $selfie = null,
        public ?array $translation = null,
        public ?array $files = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecurePlainData $plain_data = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            hash: (string) ($data['hash'] ?? ''),
            data: isset($data['data']) ? Hydrator::object($data['data'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureData::class) : null,
            front_side: isset($data['front_side']) ? Hydrator::object($data['front_side'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureFile::class) : null,
            reverse_side: isset($data['reverse_side']) ? Hydrator::object($data['reverse_side'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureFile::class) : null,
            selfie: isset($data['selfie']) ? Hydrator::object($data['selfie'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureFile::class) : null,
            translation: isset($data['translation']) ? Hydrator::list($data['translation'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureFile::class) : null,
            files: isset($data['files']) ? Hydrator::list($data['files'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureFile::class) : null,
            plain_data: isset($data['plain_data']) ? Hydrator::object($data['plain_data'], \Bazzastyle\BazzaUserBot\Tl\Type\SecurePlainData::class) : null,
        );
    }
}
