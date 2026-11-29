<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Telegram Passport authorization form
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.authorizationForm.html
 *
 * @param list<Type\SecureRequiredType> $required_types Required [Telegram
 *     Passport](https://core.telegram.org/passport)
 *     documents
 * @param list<Type\SecureValue> $values Already submitted [Telegram
 *     Passport](https://core.telegram.org/passport) documents
 * @param list<Type\SecureValueError> $errors [Telegram
 *     Passport](https://core.telegram.org/passport) errors
 * @param list<Type\User> $users Info about the bot to which the form will be submitted
 * @param string|null $privacy_policy_url URL of the service's privacy policy
 */
final readonly class AuthorizationForm implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\AuthorizationForm
{
    use ConstructorTrait;

    public const TL = 'account.authorizationForm';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $required_types,
        public array $values,
        public array $errors,
        public array $users,
        public ?string $privacy_policy_url = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            required_types: Hydrator::list($data['required_types'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SecureRequiredType::class),
            values: Hydrator::list($data['values'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SecureValue::class),
            errors: Hydrator::list($data['errors'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueError::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            privacy_policy_url: isset($data['privacy_policy_url']) ? (string) $data['privacy_policy_url'] : null,
        );
    }
}
