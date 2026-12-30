<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * agentModel attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/agentModel.html
 *
 * @param string $id
 * @param string $name
 * @param bool $effort_supported
 * @param string|null $description
 * @param int|null $icon_emoji_id
 */
final readonly class AgentModel implements \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Model
{
    use ConstructorTrait;

    public const TL = 'agentModel';
    public const FLAG_TRUE = ['effort_supported'];

    public function __construct(
        public string $id,
        public string $name,
        public bool $effort_supported = false,
        public ?string $description = null,
        public ?int $icon_emoji_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            effort_supported: (bool) ($data['effort_supported'] ?? false),
            description: isset($data['description']) ? (string) $data['description'] : null,
            icon_emoji_id: isset($data['icon_emoji_id']) ? (int) $data['icon_emoji_id'] : null,
        );
    }
}
