<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new SMS job was received
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateSmsJob.html
 *
 * @param string $job_id SMS job ID
 */
final readonly class UpdateSmsJob implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateSmsJob';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $job_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            job_id: (string) ($data['job_id'] ?? ''),
        );
    }
}
