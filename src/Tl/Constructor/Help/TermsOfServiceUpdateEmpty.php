<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No changes were made to telegram's terms of service
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.termsOfServiceUpdateEmpty.html
 *
 * @param int $expires New TOS updates will have to be queried using
 *     [help.getTermsOfServiceUpdate](https://docs.madelineproto.xyz/API_docs/methods/help.getTermsOfServiceUpdate.html)
 *     in `expires` seconds
 */
final readonly class TermsOfServiceUpdateEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfServiceUpdate
{
    use ConstructorTrait;

    public const TL = 'help.termsOfServiceUpdateEmpty';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $expires,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            expires: (int) ($data['expires'] ?? 0),
        );
    }
}
