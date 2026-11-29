<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Auth;

use Bazzastyle\BazzaUserBot\Config\Config;

/**
 * Lista piatta di id utente autorizzati (variabile ADMINS, separati da virgola).
 * Per un userbot sono i "proprietari": chi può dare comandi via messaggi in arrivo.
 */
final class AdminList
{
    /** @var array<int, true> */
    private readonly array $ids;

    /** @param array<int, int|string> $ids */
    public function __construct(array $ids = [])
    {
        $normalized = [];
        foreach ($ids as $id) {
            if (is_numeric($id)) {
                $normalized[(int) $id] = true;
            }
        }

        $this->ids = $normalized;
    }

    public static function fromConfig(Config $config, string $key = 'ADMINS'): self
    {
        $raw = $config->getString($key, '') ?? '';

        return new self(array_filter(
            array_map('trim', explode(',', $raw)),
            static fn (string $id): bool => $id !== '',
        ));
    }

    public function isAdmin(int|string|null $userId): bool
    {
        return $userId !== null && is_numeric($userId) && isset($this->ids[(int) $userId]);
    }

    public function isEmpty(): bool
    {
        return $this->ids === [];
    }

    /** @return array<int, int> */
    public function all(): array
    {
        return array_keys($this->ids);
    }
}
