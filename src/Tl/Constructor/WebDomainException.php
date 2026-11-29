<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * webDomainException attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webDomainException.html
 *
 * @param string $domain
 * @param string $url
 * @param string $title
 * @param int|null $favicon
 */
final readonly class WebDomainException implements \Bazzastyle\BazzaUserBot\Tl\Type\WebDomainException
{
    use ConstructorTrait;

    public const TL = 'webDomainException';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $domain,
        public string $url,
        public string $title,
        public ?int $favicon = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            domain: (string) ($data['domain'] ?? ''),
            url: (string) ($data['url'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            favicon: isset($data['favicon']) ? (int) $data['favicon'] : null,
        );
    }
}
