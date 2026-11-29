<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A report option for a sponsored message ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sponsoredMessageReportOption.html
 *
 * @param string $text Localized description of the option.
 * @param string $option Option identifier to pass to
 *     [channels.reportSponsoredMessage](https://docs.madelineproto.xyz/API_docs/methods/channels.reportSponsoredMessage.html).
 */
final readonly class SponsoredMessageReportOption implements \Bazzastyle\BazzaUserBot\Tl\Type\SponsoredMessageReportOption
{
    use ConstructorTrait;

    public const TL = 'sponsoredMessageReportOption';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $text,
        public string $option,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: (string) ($data['text'] ?? ''),
            option: (string) ($data['option'] ?? ''),
        );
    }
}
