<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Invalidate all previous action updates. E.g. when user deletes entered text or aborts a video
 *     upload.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sendMessageCancelAction.html
 */
final readonly class SendMessageCancelAction implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'sendMessageCancelAction';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
