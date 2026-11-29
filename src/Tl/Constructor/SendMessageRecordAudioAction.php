<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * User is recording a voice message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sendMessageRecordAudioAction.html
 */
final readonly class SendMessageRecordAudioAction implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'sendMessageRecordAudioAction';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
