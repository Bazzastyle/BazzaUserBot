<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * account.simBindState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.simBindState.html
 *
 * @param bool $bound
 * @param bool $primary
 * @param bool $weak
 * @param bool $required
 * @param bool $restricted
 * @param bool $limited
 * @param int|null $until_date
 * @param Type\SimBindPrompt|null $prompt
 * @param int|null $next_check
 * @param int|null $last_seq
 */
final readonly class SimBindState implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SimBindState
{
    use ConstructorTrait;

    public const TL = 'account.simBindState';
    public const FLAG_TRUE = ['bound', 'primary', 'weak', 'required', 'restricted', 'limited'];

    public function __construct(
        public bool $bound = false,
        public bool $primary = false,
        public bool $weak = false,
        public bool $required = false,
        public bool $restricted = false,
        public bool $limited = false,
        public ?int $until_date = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SimBindPrompt $prompt = null,
        public ?int $next_check = null,
        public ?int $last_seq = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bound: (bool) ($data['bound'] ?? false),
            primary: (bool) ($data['primary'] ?? false),
            weak: (bool) ($data['weak'] ?? false),
            required: (bool) ($data['required'] ?? false),
            restricted: (bool) ($data['restricted'] ?? false),
            limited: (bool) ($data['limited'] ?? false),
            until_date: isset($data['until_date']) ? (int) $data['until_date'] : null,
            prompt: isset($data['prompt']) ? Hydrator::object($data['prompt'], \Bazzastyle\BazzaUserBot\Tl\Type\SimBindPrompt::class) : null,
            next_check: isset($data['next_check']) ? (int) $data['next_check'] : null,
            last_seq: isset($data['last_seq']) ? (int) $data['last_seq'] : null,
        );
    }
}
