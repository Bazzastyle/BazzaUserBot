<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to pay for a Telegram Star subscription ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceChatInviteSubscription.html
 *
 * @param string $hash The [invitation link of the Telegram Star subscription
 *     »](https://core.telegram.org/api/stars#star-subscriptions)
 */
final readonly class InputInvoiceChatInviteSubscription implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceChatInviteSubscription';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (string) ($data['hash'] ?? ''),
        );
    }
}
