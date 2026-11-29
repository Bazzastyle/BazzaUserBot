<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a bot logged in using the Telegram login widget
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webAuthorization.html
 *
 * @param int $hash Authorization hash
 * @param int $bot_id Bot ID
 * @param string $domain The domain name of the website on which the user has logged in.
 * @param string $browser Browser user-agent
 * @param string $platform Platform
 * @param int $date_created When was the web session created
 * @param int $date_active When was the web session last active
 * @param string $ip IP address
 * @param string $region Region, determined from IP address
 */
final readonly class WebAuthorization implements \Bazzastyle\BazzaUserBot\Tl\Type\WebAuthorization
{
    use ConstructorTrait;

    public const TL = 'webAuthorization';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public int $bot_id,
        public string $domain,
        public string $browser,
        public string $platform,
        public int $date_created,
        public int $date_active,
        public string $ip,
        public string $region,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            bot_id: (int) ($data['bot_id'] ?? 0),
            domain: (string) ($data['domain'] ?? ''),
            browser: (string) ($data['browser'] ?? ''),
            platform: (string) ($data['platform'] ?? ''),
            date_created: (int) ($data['date_created'] ?? 0),
            date_active: (int) ($data['date_active'] ?? 0),
            ip: (string) ($data['ip'] ?? ''),
            region: (string) ($data['region'] ?? ''),
        );
    }
}
