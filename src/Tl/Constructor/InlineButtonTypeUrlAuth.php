<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inlineButtonTypeUrlAuth attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineButtonTypeUrlAuth.html
 *
 * @param string $url
 * @param int $button_id
 * @param string|null $fwd_text
 */
final readonly class InlineButtonTypeUrlAuth implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType
{
    use ConstructorTrait;

    public const TL = 'inlineButtonTypeUrlAuth';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $button_id,
        public ?string $fwd_text = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            button_id: (int) ($data['button_id'] ?? 0),
            fwd_text: isset($data['fwd_text']) ? (string) $data['fwd_text'] : null,
        );
    }
}
