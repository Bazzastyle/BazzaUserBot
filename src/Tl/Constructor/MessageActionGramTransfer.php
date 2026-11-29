<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionGramTransfer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGramTransfer.html
 *
 * @param int $amount
 * @param string $peer_address
 * @param string $transaction_id
 * @param bool $comment_encrypted
 * @param string|null $comment
 * @param string|null $onramp_provider_name
 */
final readonly class MessageActionGramTransfer implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGramTransfer';
    public const FLAG_TRUE = ['comment_encrypted'];

    public function __construct(
        public int $amount,
        public string $peer_address,
        public string $transaction_id,
        public bool $comment_encrypted = false,
        public ?string $comment = null,
        public ?string $onramp_provider_name = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            amount: (int) ($data['amount'] ?? 0),
            peer_address: (string) ($data['peer_address'] ?? ''),
            transaction_id: (string) ($data['transaction_id'] ?? ''),
            comment_encrypted: (bool) ($data['comment_encrypted'] ?? false),
            comment: isset($data['comment']) ? (string) $data['comment'] : null,
            onramp_provider_name: isset($data['onramp_provider_name']) ? (string) $data['onramp_provider_name'] : null,
        );
    }
}
