<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Private info associated to the password info (recovery email, telegram passport info &amp; so on)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.passwordSettings.html
 *
 * @param string|null $email [2FA Recovery
 *     email](https://core.telegram.org/api/srp#email-verification)
 * @param Type\SecureSecretSettings|null $secure_settings Telegram
 *     [passport](https://core.telegram.org/passport)
 *     settings
 */
final readonly class PasswordSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasswordSettings
{
    use ConstructorTrait;

    public const TL = 'account.passwordSettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $email = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecureSecretSettings $secure_settings = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            email: isset($data['email']) ? (string) $data['email'] : null,
            secure_settings: isset($data['secure_settings']) ? Hydrator::object($data['secure_settings'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureSecretSettings::class) : null,
        );
    }
}
