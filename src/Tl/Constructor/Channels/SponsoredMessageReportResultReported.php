<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Channels;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The sponsored message was reported successfully.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channels.sponsoredMessageReportResultReported.html
 */
final readonly class SponsoredMessageReportResultReported implements \Bazzastyle\BazzaUserBot\Tl\Type\Channels\SponsoredMessageReportResult
{
    use ConstructorTrait;

    public const TL = 'channels.sponsoredMessageReportResultReported';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
