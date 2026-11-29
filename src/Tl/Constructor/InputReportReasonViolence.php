<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Report for violence
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputReportReasonViolence.html
 */
final readonly class InputReportReasonViolence implements \Bazzastyle\BazzaUserBot\Tl\Type\ReportReason
{
    use ConstructorTrait;

    public const TL = 'inputReportReasonViolence';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
