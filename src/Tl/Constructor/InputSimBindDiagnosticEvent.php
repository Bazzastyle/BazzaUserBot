<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputSimBindDiagnosticEvent attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSimBindDiagnosticEvent.html
 *
 * @param string $event_id
 * @param string $trigger
 * @param string $network
 * @param int $client_date
 * @param bool $sim_present
 * @param bool $sim_changed
 * @param string|null $correlation_id
 * @param list<Type\InputSimBindDiagnosticSubscription>|null $subscriptions
 * @param int|null $active_subscription_count
 * @param int|null $background_seconds
 * @param int|null $check_duration_ms
 * @param string|null $reason
 * @param string|null $ui_event
 * @param int|null $local_bound_subscription_id
 * @param string|null $code_entry
 * @param string|null $retriever_result
 * @param string|null $retriever_error
 * @param int|null $cached_state_age_seconds
 * @param string|null $last_server_outcome
 * @param Type\InputSimInfo|null $sim
 */
final readonly class InputSimBindDiagnosticEvent implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSimBindDiagnosticEvent
{
    use ConstructorTrait;

    public const TL = 'inputSimBindDiagnosticEvent';
    public const FLAG_TRUE = ['sim_present', 'sim_changed'];

    public function __construct(
        public string $event_id,
        public string $trigger,
        public string $network,
        public int $client_date,
        public bool $sim_present = false,
        public bool $sim_changed = false,
        public ?string $correlation_id = null,
        public ?array $subscriptions = null,
        public ?int $active_subscription_count = null,
        public ?int $background_seconds = null,
        public ?int $check_duration_ms = null,
        public ?string $reason = null,
        public ?string $ui_event = null,
        public ?int $local_bound_subscription_id = null,
        public ?string $code_entry = null,
        public ?string $retriever_result = null,
        public ?string $retriever_error = null,
        public ?int $cached_state_age_seconds = null,
        public ?string $last_server_outcome = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputSimInfo $sim = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            event_id: (string) ($data['event_id'] ?? ''),
            trigger: (string) ($data['trigger'] ?? ''),
            network: (string) ($data['network'] ?? ''),
            client_date: (int) ($data['client_date'] ?? 0),
            sim_present: (bool) ($data['sim_present'] ?? false),
            sim_changed: (bool) ($data['sim_changed'] ?? false),
            correlation_id: isset($data['correlation_id']) ? (string) $data['correlation_id'] : null,
            subscriptions: isset($data['subscriptions']) ? Hydrator::list($data['subscriptions'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSimBindDiagnosticSubscription::class) : null,
            active_subscription_count: isset($data['active_subscription_count']) ? (int) $data['active_subscription_count'] : null,
            background_seconds: isset($data['background_seconds']) ? (int) $data['background_seconds'] : null,
            check_duration_ms: isset($data['check_duration_ms']) ? (int) $data['check_duration_ms'] : null,
            reason: isset($data['reason']) ? (string) $data['reason'] : null,
            ui_event: isset($data['ui_event']) ? (string) $data['ui_event'] : null,
            local_bound_subscription_id: isset($data['local_bound_subscription_id']) ? (int) $data['local_bound_subscription_id'] : null,
            code_entry: isset($data['code_entry']) ? (string) $data['code_entry'] : null,
            retriever_result: isset($data['retriever_result']) ? (string) $data['retriever_result'] : null,
            retriever_error: isset($data['retriever_error']) ? (string) $data['retriever_error'] : null,
            cached_state_age_seconds: isset($data['cached_state_age_seconds']) ? (int) $data['cached_state_age_seconds'] : null,
            last_server_outcome: isset($data['last_server_outcome']) ? (string) $data['last_server_outcome'] : null,
            sim: isset($data['sim']) ? Hydrator::object($data['sim'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSimInfo::class) : null,
        );
    }
}
