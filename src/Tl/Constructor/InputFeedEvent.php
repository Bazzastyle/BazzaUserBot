<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputFeedEvent attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputFeedEvent.html
 *
 * @param Type\InputPeer $peer
 * @param int $msg_id
 * @param string $action
 * @param string $surface
 * @param int|null $recommendation_id
 * @param int|null $recommendation_rank
 * @param string|null $recommendation_role
 * @param string|null $kind
 * @param int|null $duration_ms
 * @param int|null $event_time
 * @param int|null $random_id
 */
final readonly class InputFeedEvent implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFeedEvent
{
    use ConstructorTrait;

    public const TL = 'inputFeedEvent';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $msg_id,
        public string $action,
        public string $surface,
        public ?int $recommendation_id = null,
        public ?int $recommendation_rank = null,
        public ?string $recommendation_role = null,
        public ?string $kind = null,
        public ?int $duration_ms = null,
        public ?int $event_time = null,
        public ?int $random_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
            action: (string) ($data['action'] ?? ''),
            surface: (string) ($data['surface'] ?? ''),
            recommendation_id: isset($data['recommendation_id']) ? (int) $data['recommendation_id'] : null,
            recommendation_rank: isset($data['recommendation_rank']) ? (int) $data['recommendation_rank'] : null,
            recommendation_role: isset($data['recommendation_role']) ? (string) $data['recommendation_role'] : null,
            kind: isset($data['kind']) ? (string) $data['kind'] : null,
            duration_ms: isset($data['duration_ms']) ? (int) $data['duration_ms'] : null,
            event_time: isset($data['event_time']) ? (int) $data['event_time'] : null,
            random_id: isset($data['random_id']) ? (int) $data['random_id'] : null,
        );
    }
}
