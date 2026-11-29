<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Text of a text message with an invitation to install Telegram.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.inviteText.html
 *
 * @param string $message Text of the message
 */
final readonly class InviteText implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\InviteText
{
    use ConstructorTrait;

    public const TL = 'help.inviteText';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
        );
    }
}
