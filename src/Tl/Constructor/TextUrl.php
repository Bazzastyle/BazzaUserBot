<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Link
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/textUrl.html
 *
 * @param Type\RichText $text Text of link
 * @param string $url Webpage HTTP URL
 * @param int $webpage_id If a preview was already generated for the page, the page ID
 */
final readonly class TextUrl implements \Bazzastyle\BazzaUserBot\Tl\Type\RichText
{
    use ConstructorTrait;

    public const TL = 'textUrl';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
        public string $url,
        public int $webpage_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            url: (string) ($data['url'] ?? ''),
            webpage_id: (int) ($data['webpage_id'] ?? 0),
        );
    }
}
