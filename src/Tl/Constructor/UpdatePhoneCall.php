<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An incoming phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePhoneCall.html
 *
 * @param Type\PhoneCall $phone_call Phone call
 */
final readonly class UpdatePhoneCall implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePhoneCall';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall $phone_call,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone_call: Hydrator::object($data['phone_call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall::class),
        );
    }
}
