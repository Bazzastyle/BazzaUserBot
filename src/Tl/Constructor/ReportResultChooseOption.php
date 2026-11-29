<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user must choose one of the following options, and then messages.report must be re-invoked,
 *     passing the option's option identifier to messages.report.option.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/reportResultChooseOption.html
 *
 * @param string $title Title of the option popup
 * @param list<Type\MessageReportOption> $options Available options, rendered as menu entries.
 */
final readonly class ReportResultChooseOption implements \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult
{
    use ConstructorTrait;

    public const TL = 'reportResultChooseOption';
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
            options: Hydrator::list($data['options'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReportOption::class),
        );
    }
}
