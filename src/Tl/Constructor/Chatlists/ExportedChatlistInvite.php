<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Chatlists;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about an exported chat folder deep link ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatlists.exportedChatlistInvite.html
 *
 * @param Type\DialogFilter $filter Folder ID
 * @param Type\ExportedChatlistInvite $invite The exported [chat folder deep link
 *     »](https://core.telegram.org/api/links#chat-folder-links).
 */
final readonly class ExportedChatlistInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ExportedChatlistInvite
{
    use ConstructorTrait;

    public const TL = 'chatlists.exportedChatlistInvite';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter $filter,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatlistInvite $invite,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filter: Hydrator::object($data['filter'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter::class),
            invite: Hydrator::object($data['invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatlistInvite::class),
        );
    }
}
