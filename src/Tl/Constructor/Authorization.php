<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Logged-in session
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/authorization.html
 *
 * @param int $hash Identifier
 * @param string $device_model Device model
 * @param string $platform Platform
 * @param string $system_version System version
 * @param int $api_id [API ID](https://core.telegram.org/api/obtaining_api_id)
 * @param string $app_name App name
 * @param string $app_version App version
 * @param int $date_created When was the session created
 * @param int $date_active When was the session last active
 * @param string $ip Last known IP
 * @param string $country Country determined from IP
 * @param string $region Region determined from IP
 * @param bool $current Whether this is the current session
 * @param bool $official_app Whether the session is from an official app
 * @param bool $password_pending Whether the session is still waiting for a 2FA password
 * @param bool $encrypted_requests_disabled Whether this session will accept encrypted chats
 * @param bool $call_requests_disabled Whether this session will accept phone calls
 * @param bool $unconfirmed Whether the session is [unconfirmed, see here
 *     »](https://core.telegram.org/api/auth#confirming-login) for more info.
 * @param bool $sim_bind_primary
 */
final readonly class Authorization implements \Bazzastyle\BazzaUserBot\Tl\Type\Authorization
{
    use ConstructorTrait;

    public const TL = 'authorization';
    public const FLAG_TRUE = ['current', 'official_app', 'password_pending', 'encrypted_requests_disabled', 'call_requests_disabled', 'unconfirmed', 'sim_bind_primary'];

    public function __construct(
        public int $hash,
        public string $device_model,
        public string $platform,
        public string $system_version,
        public int $api_id,
        public string $app_name,
        public string $app_version,
        public int $date_created,
        public int $date_active,
        public string $ip,
        public string $country,
        public string $region,
        public bool $current = false,
        public bool $official_app = false,
        public bool $password_pending = false,
        public bool $encrypted_requests_disabled = false,
        public bool $call_requests_disabled = false,
        public bool $unconfirmed = false,
        public bool $sim_bind_primary = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            device_model: (string) ($data['device_model'] ?? ''),
            platform: (string) ($data['platform'] ?? ''),
            system_version: (string) ($data['system_version'] ?? ''),
            api_id: (int) ($data['api_id'] ?? 0),
            app_name: (string) ($data['app_name'] ?? ''),
            app_version: (string) ($data['app_version'] ?? ''),
            date_created: (int) ($data['date_created'] ?? 0),
            date_active: (int) ($data['date_active'] ?? 0),
            ip: (string) ($data['ip'] ?? ''),
            country: (string) ($data['country'] ?? ''),
            region: (string) ($data['region'] ?? ''),
            current: (bool) ($data['current'] ?? false),
            official_app: (bool) ($data['official_app'] ?? false),
            password_pending: (bool) ($data['password_pending'] ?? false),
            encrypted_requests_disabled: (bool) ($data['encrypted_requests_disabled'] ?? false),
            call_requests_disabled: (bool) ($data['call_requests_disabled'] ?? false),
            unconfirmed: (bool) ($data['unconfirmed'] ?? false),
            sim_bind_primary: (bool) ($data['sim_bind_primary'] ?? false),
        );
    }
}
