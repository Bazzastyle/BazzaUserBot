<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Birthday information of a contact.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contactBirthday.html
 *
 * @param int $contact_id User ID.
 * @param Type\Birthday $birthday Birthday information.
 */
final readonly class ContactBirthday implements \Bazzastyle\BazzaUserBot\Tl\Type\ContactBirthday
{
    use ConstructorTrait;

    public const TL = 'contactBirthday';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $contact_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Birthday $birthday,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            contact_id: (int) ($data['contact_id'] ?? 0),
            birthday: Hydrator::object($data['birthday'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Birthday::class),
        );
    }
}
