<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Required type
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureRequiredType.html
 *
 * @param Type\SecureValueType $type Secure value type
 * @param bool $native_names Native names
 * @param bool $selfie_required Is a selfie required
 * @param bool $translation_required Is a translation required
 */
final readonly class SecureRequiredType implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureRequiredType
{
    use ConstructorTrait;

    public const TL = 'secureRequiredType';
    public const FLAG_TRUE = ['native_names', 'selfie_required', 'translation_required'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public bool $native_names = false,
        public bool $selfie_required = false,
        public bool $translation_required = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            native_names: (bool) ($data['native_names'] ?? false),
            selfie_required: (bool) ($data['selfie_required'] ?? false),
            translation_required: (bool) ($data['translation_required'] ?? false),
        );
    }
}
