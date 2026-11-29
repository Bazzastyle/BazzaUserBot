<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The report was sent successfully, no further actions are required.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/reportResultReported.html
 */
final readonly class ReportResultReported implements \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult
{
    use ConstructorTrait;

    public const TL = 'reportResultReported';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
