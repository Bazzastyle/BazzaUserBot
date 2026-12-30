<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputSimEnvironment attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSimEnvironment.html
 *
 * @param bool $wifi
 * @param bool $cellular
 * @param bool $vpn
 * @param bool $roaming
 * @param bool $airplane
 * @param string|null $network_mcc_mnc
 */
final readonly class InputSimEnvironment implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSimEnvironment
{
    use ConstructorTrait;

    public const TL = 'inputSimEnvironment';
    public const FLAG_TRUE = ['wifi', 'cellular', 'vpn', 'roaming', 'airplane'];

    public function __construct(
        public bool $wifi = false,
        public bool $cellular = false,
        public bool $vpn = false,
        public bool $roaming = false,
        public bool $airplane = false,
        public ?string $network_mcc_mnc = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            wifi: (bool) ($data['wifi'] ?? false),
            cellular: (bool) ($data['cellular'] ?? false),
            vpn: (bool) ($data['vpn'] ?? false),
            roaming: (bool) ($data['roaming'] ?? false),
            airplane: (bool) ($data['airplane'] ?? false),
            network_mcc_mnc: isset($data['network_mcc_mnc']) ? (string) $data['network_mcc_mnc'] : null,
        );
    }
}
