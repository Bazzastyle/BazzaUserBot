<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains a confirmation text to be shown to the user, upon importing chat history, click here for
 *     more info ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.checkedHistoryImportPeer.html
 *
 * @param string $confirm_text A confirmation text to be shown to the user, upon [importing chat
 *     history »](https://core.telegram.org/api/import).
 */
final readonly class CheckedHistoryImportPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\CheckedHistoryImportPeer
{
    use ConstructorTrait;

    public const TL = 'messages.checkedHistoryImportPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $confirm_text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            confirm_text: (string) ($data['confirm_text'] ?? ''),
        );
    }
}
