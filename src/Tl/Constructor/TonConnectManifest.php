<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * tonConnectManifest attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/tonConnectManifest.html
 *
 * @param string $url
 * @param string $name
 * @param Type\WebDocument|null $icon
 */
final readonly class TonConnectManifest implements \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectManifest
{
    use ConstructorTrait;

    public const TL = 'tonConnectManifest';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public string $name,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $icon = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            icon: isset($data['icon']) ? Hydrator::object($data['icon'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
        );
    }
}
