<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Successfully imported contact.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/importedContact.html
 *
 * @param int $user_id User identifier
 * @param int $client_id The contact's client identifier (passed to one of the
 *     [InputContact](https://docs.madelineproto.xyz/API_docs/types/InputContact.html)
 *     constructors)
 */
final readonly class ImportedContact implements \Bazzastyle\BazzaUserBot\Tl\Type\ImportedContact
{
    use ConstructorTrait;

    public const TL = 'importedContact';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $client_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            client_id: (int) ($data['client_id'] ?? 0),
        );
    }
}
