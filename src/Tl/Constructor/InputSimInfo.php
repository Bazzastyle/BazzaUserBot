<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputSimInfo attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSimInfo.html
 *
 * @param bool $ambiguous
 * @param int|null $subscription_id
 * @param string|null $carrier
 * @param string|null $ios_token
 */
final readonly class InputSimInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSimInfo
{
    use ConstructorTrait;

    public const TL = 'inputSimInfo';
    public const FLAG_TRUE = ['ambiguous'];

    public function __construct(
        public bool $ambiguous = false,
        public ?int $subscription_id = null,
        public ?string $carrier = null,
        public ?string $ios_token = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            ambiguous: (bool) ($data['ambiguous'] ?? false),
            subscription_id: isset($data['subscription_id']) ? (int) $data['subscription_id'] : null,
            carrier: isset($data['carrier']) ? (string) $data['carrier'] : null,
            ios_token: isset($data['ios_token']) ? (string) $data['ios_token'] : null,
        );
    }
}
