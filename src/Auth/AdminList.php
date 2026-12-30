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
    /** @var list<int> */
    private readonly array $ids;

    /** @param array<int, int|string> $ids */
    public function __construct(array $ids = [])
    {
        $normalized = [];
        foreach ($ids as $id) {
            if (is_numeric($id)) {
                $normalized[] = (int) $id;
            }
        }

        $this->ids = array_values(array_unique($normalized));
    }

    public static function fromConfig(Config $config, string $key = 'ADMINS'): self
    {
        $raw = $config->getString($key, '') ?? '';

        // Spaces around an id and empty items ("5, ,6") are dealt with by the constructor: it only keeps numeric values.
        return new self(explode(',', $raw));
    }

    public function isAdmin(int|string|null $userId): bool
    {
        return $userId !== null && is_numeric($userId) && in_array((int) $userId, $this->ids, true);
    }

    public function isEmpty(): bool
    {
        return $this->ids === [];
    }

    /** @return list<int> */
    public function all(): array
    {
        return $this->ids;
    }
}
