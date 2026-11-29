<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Popular contact
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/popularContact.html
 *
 * @param int $client_id Contact identifier
 * @param int $importers How many people imported this contact
 */
final readonly class PopularContact implements \Bazzastyle\BazzaUserBot\Tl\Type\PopularContact
{
    use ConstructorTrait;

    public const TL = 'popularContact';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $client_id,
        public int $importers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            client_id: (int) ($data['client_id'] ?? 0),
            importers: (int) ($data['importers'] ?? 0),
        );
    }
}
