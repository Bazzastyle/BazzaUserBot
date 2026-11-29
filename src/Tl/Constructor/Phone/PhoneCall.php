<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Phone;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A VoIP phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phone.phoneCall.html
 *
 * @param Type\PhoneCall $phone_call The VoIP phone call
 * @param list<Type\User> $users VoIP phone call participants
 */
final readonly class PhoneCall implements \Bazzastyle\BazzaUserBot\Tl\Type\Phone\PhoneCall
{
    use ConstructorTrait;

    public const TL = 'phone.phoneCall';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall $phone_call,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone_call: Hydrator::object($data['phone_call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
