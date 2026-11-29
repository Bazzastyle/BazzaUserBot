<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Channels;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user must choose a report option from the localized options available in options, and after
 *     selection, channels.reportSponsoredMessage must be invoked again, passing the option's option
 *     field to the option param of the method.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channels.sponsoredMessageReportResultChooseOption.html
 *
 * @param string $title Title of the option selection popup.
 * @param list<Type\SponsoredMessageReportOption> $options Localized list of options.
 */
final readonly class SponsoredMessageReportResultChooseOption implements \Bazzastyle\BazzaUserBot\Tl\Type\Channels\SponsoredMessageReportResult
{
    use ConstructorTrait;

    public const TL = 'channels.sponsoredMessageReportResultChooseOption';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public array $options,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            options: Hydrator::list($data['options'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SponsoredMessageReportOption::class),
        );
    }
}
