<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Privacy rules were changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePrivacy.html
 *
 * @param Type\PrivacyKey $key Peers to which the privacy rules apply
 * @param list<Type\PrivacyRule> $rules New privacy rules
 */
final readonly class UpdatePrivacy implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePrivacy';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyKey $key,
        public array $rules,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            key: Hydrator::object($data['key'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyKey::class),
            rules: Hydrator::list($data['rules'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyRule::class),
        );
    }
}
