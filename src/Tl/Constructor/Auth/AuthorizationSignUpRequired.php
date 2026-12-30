<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An account with this phone number doesn't exist on telegram: the user has to enter basic
 *     information and sign up
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.authorizationSignUpRequired.html
 *
 * @param bool $sim_check_required
 * @param Type\Help\TermsOfService|null $terms_of_service Telegram's terms of service: the user must
 *     read and accept the terms of service
 *     before signing up to telegram
 */
final readonly class AuthorizationSignUpRequired implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
{
    use ConstructorTrait;

    public const TL = 'auth.authorizationSignUpRequired';
    public const FLAG_TRUE = ['sim_check_required'];

    public function __construct(
        public bool $sim_check_required = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfService $terms_of_service = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sim_check_required: (bool) ($data['sim_check_required'] ?? false),
            terms_of_service: isset($data['terms_of_service']) ? Hydrator::object($data['terms_of_service'], \Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfService::class) : null,
        );
    }
}
