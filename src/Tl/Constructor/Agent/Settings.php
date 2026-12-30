<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Agent;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * agent.settings attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/agent.settings.html
 *
 * @param list<Type\Agent\ProviderKey> $keys
 * @param bool $effort_supported
 * @param string|null $active_provider
 * @param string|null $model
 * @param string|null $model_name
 * @param string|null $effort
 */
final readonly class Settings implements \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings
{
    use ConstructorTrait;

    public const TL = 'agent.settings';
    public const FLAG_TRUE = ['effort_supported'];

    public function __construct(
        public array $keys,
        public bool $effort_supported = false,
        public ?string $active_provider = null,
        public ?string $model = null,
        public ?string $model_name = null,
        public ?string $effort = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            keys: Hydrator::list($data['keys'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Agent\ProviderKey::class),
            effort_supported: (bool) ($data['effort_supported'] ?? false),
            active_provider: isset($data['active_provider']) ? (string) $data['active_provider'] : null,
            model: isset($data['model']) ? (string) $data['model'] : null,
            model_name: isset($data['model_name']) ? (string) $data['model_name'] : null,
            effort: isset($data['effort']) ? (string) $data['effort'] : null,
        );
    }
}
