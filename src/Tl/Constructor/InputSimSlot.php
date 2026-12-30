<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputSimSlot attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSimSlot.html
 *
 * @param int $slot_index
 * @param bool $embedded
 * @param bool $number_readable
 * @param bool $number_matches
 * @param bool $data_default
 * @param int|null $sim_state
 * @param int|null $subscription_id
 * @param string|null $home_mcc_mnc
 * @param string|null $carrier
 */
final readonly class InputSimSlot implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSimSlot
{
    use ConstructorTrait;

    public const TL = 'inputSimSlot';
    public const FLAG_TRUE = ['embedded', 'number_readable', 'number_matches', 'data_default'];

    public function __construct(
        public int $slot_index,
        public bool $embedded = false,
        public bool $number_readable = false,
        public bool $number_matches = false,
        public bool $data_default = false,
        public ?int $sim_state = null,
        public ?int $subscription_id = null,
        public ?string $home_mcc_mnc = null,
        public ?string $carrier = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slot_index: (int) ($data['slot_index'] ?? 0),
            embedded: (bool) ($data['embedded'] ?? false),
            number_readable: (bool) ($data['number_readable'] ?? false),
            number_matches: (bool) ($data['number_matches'] ?? false),
            data_default: (bool) ($data['data_default'] ?? false),
            sim_state: isset($data['sim_state']) ? (int) $data['sim_state'] : null,
            subscription_id: isset($data['subscription_id']) ? (int) $data['subscription_id'] : null,
            home_mcc_mnc: isset($data['home_mcc_mnc']) ? (string) $data['home_mcc_mnc'] : null,
            carrier: isset($data['carrier']) ? (string) $data['carrier'] : null,
        );
    }
}
