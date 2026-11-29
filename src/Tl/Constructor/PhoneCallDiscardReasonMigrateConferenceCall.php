<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This phone call was migrated to a conference call.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCallDiscardReasonMigrateConferenceCall.html
 *
 * @param string $slug [Conference link »](https://core.telegram.org/api/links#conference-links)
 *     slug.
 */
final readonly class PhoneCallDiscardReasonMigrateConferenceCall implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallDiscardReason
{
    use ConstructorTrait;

    public const TL = 'phoneCallDiscardReasonMigrateConferenceCall';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $slug,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}
