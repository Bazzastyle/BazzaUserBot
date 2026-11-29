<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an audio file
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/documentAttributeAudio.html
 *
 * @param int $duration Duration in seconds
 * @param bool $voice Whether this is a voice message
 * @param string|null $title Name of song
 * @param string|null $performer Performer
 * @param string|null $waveform
 */
final readonly class DocumentAttributeAudio implements \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute
{
    use ConstructorTrait;

    public const TL = 'documentAttributeAudio';
    public const FLAG_TRUE = ['voice'];

    public function __construct(
        public int $duration,
        public bool $voice = false,
        public ?string $title = null,
        public ?string $performer = null,
        public ?string $waveform = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            duration: (int) ($data['duration'] ?? 0),
            voice: (bool) ($data['voice'] ?? false),
            title: isset($data['title']) ? (string) $data['title'] : null,
            performer: isset($data['performer']) ? (string) $data['performer'] : null,
            waveform: isset($data['waveform']) ? (string) $data['waveform'] : null,
        );
    }
}
