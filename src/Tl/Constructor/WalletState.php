<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletState.html
 *
 * @param string $address
 * @param string $public_key
 * @param int $balance
 * @param bool $backup_enabled
 * @param bool $can_export_phrase
 * @param bool $can_enable_backup
 */
final readonly class WalletState implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletState
{
    use ConstructorTrait;

    public const TL = 'walletState';
    public const FLAG_TRUE = ['backup_enabled', 'can_export_phrase', 'can_enable_backup'];

    public function __construct(
        public string $address,
        public string $public_key,
        public int $balance,
        public bool $backup_enabled = false,
        public bool $can_export_phrase = false,
        public bool $can_enable_backup = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            address: (string) ($data['address'] ?? ''),
            public_key: (string) ($data['public_key'] ?? ''),
            balance: (int) ($data['balance'] ?? 0),
            backup_enabled: (bool) ($data['backup_enabled'] ?? false),
            can_export_phrase: (bool) ($data['can_export_phrase'] ?? false),
            can_enable_backup: (bool) ($data['can_enable_backup'] ?? false),
        );
    }
}
