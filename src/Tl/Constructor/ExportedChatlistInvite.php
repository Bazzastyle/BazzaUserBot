<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Exported chat folder deep link ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/exportedChatlistInvite.html
 *
 * @param string $title Name of the link
 * @param string $url The [chat folder deep link
 *     »](https://core.telegram.org/api/links#chat-folder-links).
 * @param list<Type\Peer> $peers Peers to import
 */
final readonly class ExportedChatlistInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatlistInvite
{
    use ConstructorTrait;

    public const TL = 'exportedChatlistInvite';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public string $url,
        public array $peers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            url: (string) ($data['url'] ?? ''),
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
        );
    }
}
