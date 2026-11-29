<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A paid login SMS code was successfully sent.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateSentPhoneCode.html
 *
 * @param Type\Auth\SentCode $sent_code Info about the sent code.
 */
final readonly class UpdateSentPhoneCode implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateSentPhoneCode';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode $sent_code,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sent_code: Hydrator::object($data['sent_code'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class),
        );
    }
}
