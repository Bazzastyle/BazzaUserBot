<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about an SMS job.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/smsJob.html
 *
 * @param string $job_id Job ID
 * @param string $phone_number Destination phone number
 * @param string $text Text
 */
final readonly class SmsJob implements \Bazzastyle\BazzaUserBot\Tl\Type\SmsJob
{
    use ConstructorTrait;

    public const TL = 'smsJob';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $job_id,
        public string $phone_number,
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            job_id: (string) ($data['job_id'] ?? ''),
            phone_number: (string) ($data['phone_number'] ?? ''),
            text: (string) ($data['text'] ?? ''),
        );
    }
}
