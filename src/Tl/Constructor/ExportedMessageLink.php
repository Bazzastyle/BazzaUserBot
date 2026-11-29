<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Link to a message in a supergroup/channel
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/exportedMessageLink.html
 *
 * @param string $link URL
 * @param string $html Embed code
 */
final readonly class ExportedMessageLink implements \Bazzastyle\BazzaUserBot\Tl\Type\ExportedMessageLink
{
    use ConstructorTrait;

    public const TL = 'exportedMessageLink';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $link,
        public string $html,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            link: (string) ($data['link'] ?? ''),
            html: (string) ($data['html'] ?? ''),
        );
    }
}
