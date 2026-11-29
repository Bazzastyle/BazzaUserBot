<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Settings for setting up a new password
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.passwordInputSettings.html
 *
 * @param Type\PasswordKdfAlgo|null $new_algo The [SRP algorithm](https://core.telegram.org/api/srp)
 *     to use
 * @param string|null $new_password_hash The [computed password
 *     hash](https://core.telegram.org/api/srp)
 * @param string|null $hint Text hint for the password
 * @param string|null $email Password recovery email
 * @param Type\SecureSecretSettings|null $new_secure_settings Telegram
 *     [passport](https://core.telegram.org/passport)
 *     settings
 */
final readonly class PasswordInputSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasswordInputSettings
{
    use ConstructorTrait;

    public const TL = 'account.passwordInputSettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PasswordKdfAlgo $new_algo = null,
        public ?string $new_password_hash = null,
        public ?string $hint = null,
        public ?string $email = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecureSecretSettings $new_secure_settings = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            new_algo: isset($data['new_algo']) ? Hydrator::object($data['new_algo'], \Bazzastyle\BazzaUserBot\Tl\Type\PasswordKdfAlgo::class) : null,
            new_password_hash: isset($data['new_password_hash']) ? (string) $data['new_password_hash'] : null,
            hint: isset($data['hint']) ? (string) $data['hint'] : null,
            email: isset($data['email']) ? (string) $data['email'] : null,
            new_secure_settings: isset($data['new_secure_settings']) ? Hydrator::object($data['new_secure_settings'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureSecretSettings::class) : null,
        );
    }
}
