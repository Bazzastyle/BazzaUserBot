<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A pending voice message transcription » initiated with messages.transcribeAudio was updated.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateTranscribedAudio.html
 *
 * @param Type\Peer $peer Peer of the transcribed message
 * @param int $msg_id Transcribed message ID
 * @param int $transcription_id Transcription ID
 * @param string $text Transcribed text
 * @param bool $pending Whether this transcription is still pending and further
 *     [updateTranscribedAudio](https://docs.madelineproto.xyz/API_docs/constructors/updateTranscribedAudio.html)
 *     about it will be sent in the future.
 * @param list<Type\TranscriptionTimestamp>|null $timestamps
 */
final readonly class UpdateTranscribedAudio implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateTranscribedAudio';
    public const FLAG_TRUE = ['pending'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $msg_id,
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
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
            transcription_id: (int) ($data['transcription_id'] ?? 0),
            text: (string) ($data['text'] ?? ''),
            pending: (bool) ($data['pending'] ?? false),
            timestamps: isset($data['timestamps']) ? Hydrator::list($data['timestamps'], \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionTimestamp::class) : null,
        );
    }
}
