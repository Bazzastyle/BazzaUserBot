<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A preview of the webpage is currently being generated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPagePending.html
 *
 * @param int $id ID of preview
 * @param int $date When was the processing started
 * @param string|null $url URL of the webpage
 */
final readonly class WebPagePending implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPage
{
    use ConstructorTrait;

    public const TL = 'webPagePending';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $date,
        public ?string $url = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            url: isset($data['url']) ? (string) $data['url'] : null,
        );
    }
}
