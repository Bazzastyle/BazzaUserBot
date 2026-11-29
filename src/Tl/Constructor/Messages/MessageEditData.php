<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message edit data for media
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.messageEditData.html
 *
 * @param bool $caption Media caption, if the specified media's caption can be edited
 */
final readonly class MessageEditData implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MessageEditData
{
    use ConstructorTrait;

    public const TL = 'messages.messageEditData';
    public const FLAG_TRUE = ['caption'];

    public function __construct(
        public bool $caption = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            caption: (bool) ($data['caption'] ?? false),
        );
    }
}
