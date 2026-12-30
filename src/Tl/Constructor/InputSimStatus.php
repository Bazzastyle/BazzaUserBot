<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputSimStatus attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSimStatus.html
 *
 * @param Type\SimMatchStatus $status
 * @param string $trigger
 * @param int $seq
 * @param int $check_date
 * @param bool $fresh
 * @param bool $ambiguous
 * @param bool $permission_prompted
 * @param int|null $matched_subscription_id
 * @param list<Type\InputSimSlot>|null $slots
 * @param int|null $active_subscription_count
 * @param Type\InputSimEnvironment|null $env
 * @param string|null $ios_auth_status
 * @param string|null $ios_hint
 */
final readonly class InputSimStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSimStatus
{
    use ConstructorTrait;

    public const TL = 'inputSimStatus';
    public const FLAG_TRUE = ['fresh', 'ambiguous', 'permission_prompted'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SimMatchStatus $status,
        public string $trigger,
        public int $seq,
        public int $check_date,
        public bool $fresh = false,
        public bool $ambiguous = false,
        public bool $permission_prompted = false,
        public ?int $matched_subscription_id = null,
        public ?array $slots = null,
        public ?int $active_subscription_count = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputSimEnvironment $env = null,
        public ?string $ios_auth_status = null,
        public ?string $ios_hint = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            status: Hydrator::object($data['status'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SimMatchStatus::class),
            trigger: (string) ($data['trigger'] ?? ''),
            seq: (int) ($data['seq'] ?? 0),
            check_date: (int) ($data['check_date'] ?? 0),
            fresh: (bool) ($data['fresh'] ?? false),
            ambiguous: (bool) ($data['ambiguous'] ?? false),
            permission_prompted: (bool) ($data['permission_prompted'] ?? false),
            matched_subscription_id: isset($data['matched_subscription_id']) ? (int) $data['matched_subscription_id'] : null,
            slots: isset($data['slots']) ? Hydrator::list($data['slots'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSimSlot::class) : null,
            active_subscription_count: isset($data['active_subscription_count']) ? (int) $data['active_subscription_count'] : null,
            env: isset($data['env']) ? Hydrator::object($data['env'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSimEnvironment::class) : null,
            ios_auth_status: isset($data['ios_auth_status']) ? (string) $data['ios_auth_status'] : null,
            ios_hint: isset($data['ios_hint']) ? (string) $data['ios_hint'] : null,
        );
    }
}
