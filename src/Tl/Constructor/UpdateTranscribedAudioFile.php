<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateTranscribedAudioFile attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateTranscribedAudioFile.html
 *
 * @param int $transcription_id
 * @param string $text
 * @param bool $pending
 * @param list<Type\TranscriptionTimestamp>|null $timestamps
 */
final readonly class UpdateTranscribedAudioFile implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateTranscribedAudioFile';
    public const FLAG_TRUE = ['pending'];

    public function __construct(
        public int $transcription_id,
        public string $text,
        public bool $pending = false,
        public ?array $timestamps = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            transcription_id: (int) ($data['transcription_id'] ?? 0),
            text: (string) ($data['text'] ?? ''),
            pending: (bool) ($data['pending'] ?? false),
            timestamps: isset($data['timestamps']) ? Hydrator::list($data['timestamps'], \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionTimestamp::class) : null,
        );
    }
}
