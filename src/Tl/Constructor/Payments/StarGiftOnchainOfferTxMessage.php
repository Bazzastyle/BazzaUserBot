<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftOnchainOfferTxMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftOnchainOfferTxMessage.html
 *
 * @param string $destination
 * @param int $value
 * @param int $mode
 * @param string $body
 * @param Type\Payments\StarGiftOnchainOfferTxInitState|null $init_state
 */
final readonly class StarGiftOnchainOfferTxMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxMessage
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftOnchainOfferTxMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $destination,
        public int $value,
        public int $mode,
        public string $body,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxInitState $init_state = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            destination: (string) ($data['destination'] ?? ''),
            value: (int) ($data['value'] ?? 0),
            mode: (int) ($data['mode'] ?? 0),
            body: (string) ($data['body'] ?? ''),
            init_state: isset($data['init_state']) ? Hydrator::object($data['init_state'], \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxInitState::class) : null,
        );
    }
}
