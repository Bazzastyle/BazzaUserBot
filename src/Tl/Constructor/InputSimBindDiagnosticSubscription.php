<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputSimBindDiagnosticSubscription attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSimBindDiagnosticSubscription.html
 *
 * @param int $subscription_id
 * @param int|null $slot_index
 * @param int|null $sim_state
 * @param string|null $home_mcc_mnc
 */
final readonly class InputSimBindDiagnosticSubscription implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSimBindDiagnosticSubscription
{
    use ConstructorTrait;

    public const TL = 'inputSimBindDiagnosticSubscription';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $subscription_id,
        public ?int $slot_index = null,
        public ?int $sim_state = null,
        public ?string $home_mcc_mnc = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            subscription_id: (int) ($data['subscription_id'] ?? 0),
            slot_index: isset($data['slot_index']) ? (int) $data['slot_index'] : null,
            sim_state: isset($data['sim_state']) ? (int) $data['sim_state'] : null,
            home_mcc_mnc: isset($data['home_mcc_mnc']) ? (string) $data['home_mcc_mnc'] : null,
        );
    }
}
