<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Smsjobs;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * SMS jobs eligibility
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/smsjobs.eligibleToJoin.html
 *
 * @param string $terms_url Terms of service URL
 * @param int $monthly_sent_sms Monthly sent SMSes
 */
final readonly class EligibleToJoin implements \Bazzastyle\BazzaUserBot\Tl\Type\Smsjobs\EligibilityToJoin
{
    use ConstructorTrait;

    public const TL = 'smsjobs.eligibleToJoin';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $terms_url,
        public int $monthly_sent_sms,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            terms_url: (string) ($data['terms_url'] ?? ''),
            monthly_sent_sms: (int) ($data['monthly_sent_sms'] ?? 0),
        );
    }
}
