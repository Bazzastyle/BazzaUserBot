<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about an update of telegram's terms of service. If the terms of service are declined, then
 *     the account.deleteAccount method should be called with the reason 'Decline ToS update'
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.termsOfServiceUpdate.html
 *
 * @param int $expires New TOS updates will have to be queried using
 *     [help.getTermsOfServiceUpdate](https://docs.madelineproto.xyz/API_docs/methods/help.getTermsOfServiceUpdate.html)
 *     in `expires` seconds
 * @param Type\Help\TermsOfService $terms_of_service New terms of service
 */
final readonly class TermsOfServiceUpdate implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfServiceUpdate
{
    use ConstructorTrait;

    public const TL = 'help.termsOfServiceUpdate';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $expires,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfService $terms_of_service,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            expires: (int) ($data['expires'] ?? 0),
            terms_of_service: Hydrator::object($data['terms_of_service'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfService::class),
        );
    }
}
