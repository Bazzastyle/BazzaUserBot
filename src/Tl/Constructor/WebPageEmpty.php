<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No preview is available for the webpage
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPageEmpty.html
 *
 * @param int $id Preview ID
 * @param string|null $url URL of the webpage.
 */
final readonly class WebPageEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPage
{
    use ConstructorTrait;

    public const TL = 'webPageEmpty';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public ?string $url = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            url: isset($data['url']) ? (string) $data['url'] : null,
        );
    }
}
