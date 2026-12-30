<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * agentProvider attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/agentProvider.html
 *
 * @param string $id
 * @param string $title
 * @param string $vendor
 * @param string $key_url
 * @param bool $models_searchable
 * @param int|null $icon_emoji_id
 */
final readonly class AgentProvider implements \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Provider
{
    use ConstructorTrait;

    public const TL = 'agentProvider';
    public const FLAG_TRUE = ['models_searchable'];

    public function __construct(
        public string $id,
        public string $title,
        public string $vendor,
        public string $key_url,
        public bool $models_searchable = false,
        public ?int $icon_emoji_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            vendor: (string) ($data['vendor'] ?? ''),
            key_url: (string) ($data['key_url'] ?? ''),
            models_searchable: (bool) ($data['models_searchable'] ?? false),
            icon_emoji_id: isset($data['icon_emoji_id']) ? (int) $data['icon_emoji_id'] : null,
        );
    }
}
