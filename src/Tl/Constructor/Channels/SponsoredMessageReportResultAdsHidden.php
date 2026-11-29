<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Channels;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Sponsored messages were hidden for the user in all chats.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channels.sponsoredMessageReportResultAdsHidden.html
 */
final readonly class SponsoredMessageReportResultAdsHidden implements \Bazzastyle\BazzaUserBot\Tl\Type\Channels\SponsoredMessageReportResult
{
    use ConstructorTrait;

    public const TL = 'channels.sponsoredMessageReportResultAdsHidden';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
