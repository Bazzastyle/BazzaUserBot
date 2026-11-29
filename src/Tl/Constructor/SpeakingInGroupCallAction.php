<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * User is currently speaking in the group call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/speakingInGroupCallAction.html
 */
final readonly class SpeakingInGroupCallAction implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'speakingInGroupCallAction';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
