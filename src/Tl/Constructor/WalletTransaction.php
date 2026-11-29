<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletTransaction attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletTransaction.html
 *
 * @param string $id
 * @param int $amount
 * @param int $fee
 * @param int $date
 * @param Type\WalletTransactionPeer $peer
 * @param bool $incoming
 * @param bool $gasless
 * @param bool $failed
 * @param bool $key_change
 * @param bool $comment_encrypted
 * @param bool $suspected_spam
 * @param string|null $comment
 * @param string|null $tx_hash
 * @param Type\Wallet\NftItem|null $nft
 */
final readonly class WalletTransaction implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransaction
{
    use ConstructorTrait;

    public const TL = 'walletTransaction';
    public const FLAG_TRUE = ['incoming', 'gasless', 'failed', 'key_change', 'comment_encrypted', 'suspected_spam'];

    public function __construct(
        public string $id,
        public int $amount,
        public int $fee,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransactionPeer $peer,
        public bool $incoming = false,
        public bool $gasless = false,
        public bool $failed = false,
        public bool $key_change = false,
        public bool $comment_encrypted = false,
        public bool $suspected_spam = false,
        public ?string $comment = null,
        public ?string $tx_hash = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItem $nft = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            fee: (int) ($data['fee'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransactionPeer::class),
            incoming: (bool) ($data['incoming'] ?? false),
            gasless: (bool) ($data['gasless'] ?? false),
            failed: (bool) ($data['failed'] ?? false),
            key_change: (bool) ($data['key_change'] ?? false),
            comment_encrypted: (bool) ($data['comment_encrypted'] ?? false),
            suspected_spam: (bool) ($data['suspected_spam'] ?? false),
            comment: isset($data['comment']) ? (string) $data['comment'] : null,
            tx_hash: isset($data['tx_hash']) ? (string) $data['tx_hash'] : null,
            nft: isset($data['nft']) ? Hydrator::object($data['nft'], \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItem::class) : null,
        );
    }
}
