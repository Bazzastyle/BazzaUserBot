<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Transcribed text from a voice message »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.transcribedAudio.html
 *
 * @param int $transcription_id Transcription ID
 * @param string $text Transcripted text
 * @param bool $pending Whether the transcription is partial because audio transcription is still in
 *     progress, if set the user may receive further
 *     [updateTranscribedAudio](https://docs.madelineproto.xyz/API_docs/constructors/updateTranscribedAudio.html)
 *     updates with the updated transcription.
 * @param int|null $trial_remains_num For non-[Premium](https://core.telegram.org/api/premium)
 *     users, this flag will be set, indicating the remaining
 *     transcriptions in the free trial period.
 * @param int|null $trial_remains_until_date For
 *     non-[Premium](https://core.telegram.org/api/premium)
 *     users, this flag will be set, indicating the date when
 *     the `trial_remains_num` counter will be reset to the
 *     maximum value of
 *     [transcribe_audio_trial_weekly_number](https://core.telegram.org/api/config#transcribe-audio-trial-weekly-number).
 * @param list<Type\TranscriptionTimestamp>|null $timestamps
 */
final readonly class TranscribedAudio implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranscribedAudio
{
    use ConstructorTrait;

    public const TL = 'messages.transcribedAudio';
    public const FLAG_TRUE = ['pending'];

    public function __construct(
        public int $transcription_id,
        public string $text,
        public bool $pending = false,
        public ?int $trial_remains_num = null,
        public ?int $trial_remains_until_date = null,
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
            trial_remains_num: isset($data['trial_remains_num']) ? (int) $data['trial_remains_num'] : null,
            trial_remains_until_date: isset($data['trial_remains_until_date']) ? (int) $data['trial_remains_until_date'] : null,
            timestamps: isset($data['timestamps']) ? Hydrator::list($data['timestamps'], \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionTimestamp::class) : null,
        );
    }
}
