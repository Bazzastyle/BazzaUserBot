<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Configuration for two-factor authorization
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.password.html
 *
 * @param Type\PasswordKdfAlgo $new_algo The [KDF algorithm for SRP two-factor
 *     authentication](https://core.telegram.org/api/srp) to use
 *     when creating new passwords
 * @param Type\SecurePasswordKdfAlgo $new_secure_algo The KDF algorithm for telegram
 *     [passport](https://core.telegram.org/passport)
 * @param string $secure_random Secure random string
 * @param bool $has_recovery Whether the user has a recovery method configured
 * @param bool $has_secure_values Whether telegram [passport](https://core.telegram.org/passport) is
 *     enabled
 * @param bool $has_password Whether the user has a password
 * @param Type\PasswordKdfAlgo|null $current_algo The [KDF algorithm for SRP two-factor
 *     authentication](https://core.telegram.org/api/srp)
 *     of the current password
 * @param string|null $srp_B Srp B param for [SRP authorization](https://core.telegram.org/api/srp)
 * @param int|null $srp_id Srp ID param for [SRP authorization](https://core.telegram.org/api/srp)
 * @param string|null $hint Text hint for the password
 * @param string|null $email_unconfirmed_pattern A [password recovery
 *     email](https://core.telegram.org/api/srp#email-verification)
 *     with the specified
 *     [pattern](https://core.telegram.org/api/pattern) is
 *     still awaiting verification
 * @param int|null $pending_reset_date The 2FA password will be automatically removed at this date,
 *     unless the user cancels the operation
 * @param string|null $login_email_pattern A verified login email with the specified
 *     [pattern](https://core.telegram.org/api/pattern) is
 *     configured
 */
final readonly class Password implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\Password
{
    use ConstructorTrait;

    public const TL = 'account.password';
    public const FLAG_TRUE = ['has_recovery', 'has_secure_values', 'has_password'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PasswordKdfAlgo $new_algo,
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecurePasswordKdfAlgo $new_secure_algo,
        public string $secure_random,
        public bool $has_recovery = false,
        public bool $has_secure_values = false,
        public bool $has_password = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PasswordKdfAlgo $current_algo = null,
        public ?string $srp_B = null,
        public ?int $srp_id = null,
        public ?string $hint = null,
        public ?string $email_unconfirmed_pattern = null,
        public ?int $pending_reset_date = null,
        public ?string $login_email_pattern = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            new_algo: Hydrator::object($data['new_algo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PasswordKdfAlgo::class),
            new_secure_algo: Hydrator::object($data['new_secure_algo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecurePasswordKdfAlgo::class),
            secure_random: (string) ($data['secure_random'] ?? ''),
            has_recovery: (bool) ($data['has_recovery'] ?? false),
            has_secure_values: (bool) ($data['has_secure_values'] ?? false),
            has_password: (bool) ($data['has_password'] ?? false),
            current_algo: isset($data['current_algo']) ? Hydrator::object($data['current_algo'], \Bazzastyle\BazzaUserBot\Tl\Type\PasswordKdfAlgo::class) : null,
            srp_B: isset($data['srp_B']) ? (string) $data['srp_B'] : null,
            srp_id: isset($data['srp_id']) ? (int) $data['srp_id'] : null,
            hint: isset($data['hint']) ? (string) $data['hint'] : null,
            email_unconfirmed_pattern: isset($data['email_unconfirmed_pattern']) ? (string) $data['email_unconfirmed_pattern'] : null,
            pending_reset_date: isset($data['pending_reset_date']) ? (int) $data['pending_reset_date'] : null,
            login_email_pattern: isset($data['login_email_pattern']) ? (string) $data['login_email_pattern'] : null,
        );
    }
}
