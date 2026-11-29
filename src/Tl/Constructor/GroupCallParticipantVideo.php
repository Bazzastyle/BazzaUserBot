<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a video stream
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/groupCallParticipantVideo.html
 *
 * @param string $endpoint Endpoint
 * @param list<Type\GroupCallParticipantVideoSourceGroup> $source_groups Source groups
 * @param bool $paused Whether the stream is currently paused
 * @param int|null $audio_source Audio source ID
 */
final readonly class GroupCallParticipantVideo implements \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipantVideo
{
    use ConstructorTrait;

    public const TL = 'groupCallParticipantVideo';
    public const FLAG_TRUE = ['paused'];

    public function __construct(
        public string $endpoint,
        public array $source_groups,
        public bool $paused = false,
        public ?int $audio_source = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            endpoint: (string) ($data['endpoint'] ?? ''),
            source_groups: Hydrator::list($data['source_groups'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipantVideoSourceGroup::class),
            paused: (bool) ($data['paused'] ?? false),
            audio_source: isset($data['audio_source']) ? (int) $data['audio_source'] : null,
        );
    }
}
