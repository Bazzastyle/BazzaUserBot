<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Settings used by telegram servers for sending the confirm code.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/codeSettings.html
 *
 * @param bool $allow_flashcall Whether to allow phone verification via [phone
 *     calls](https://core.telegram.org/api/auth).
 * @param bool $current_number Pass true if the phone number is used on the current device. Ignored
 *     if allow_flashcall is not set.
 * @param bool $allow_app_hash If a token that will be included in eventually sent SMSs is required:
 *     required in newer versions of android, to use the [android SMS
 *     receiver
 *     APIs](https://developers.google.com/identity/sms-retriever/overview)
 * @param bool $allow_missed_call Whether this device supports receiving the code using the
 *     [auth.codeTypeMissedCall](https://docs.madelineproto.xyz/API_docs/constructors/auth.codeTypeMissedCall.html)
 *     method
 * @param bool $allow_firebase Whether Firebase auth is supported
 * @param bool $unknown_number Set this flag if there is a SIM card in the current device, but it is
 *     not possible to check whether the specified phone number matches the
 *     SIM's phone number.
 * @param list<string>|null $logout_tokens Previously stored future auth tokens, see [the
 *     documentation for more info
 *     »](https://core.telegram.org/api/auth#future-auth-tokens)
 * @param string|null $token Used only by official iOS apps for Firebase auth: device token for
 *     apple push.
 * @param bool|null $app_sandbox Used only by official iOS apps for firebase auth: whether a
 *     sandbox-certificate will be used during transmission of the push
 *     notification.
 * @param Type\InputSimStatus|null $sim_status
 */
final readonly class CodeSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\CodeSettings
{
    use ConstructorTrait;

    public const TL = 'codeSettings';
    public const FLAG_TRUE = ['allow_flashcall', 'current_number', 'allow_app_hash', 'allow_missed_call', 'allow_firebase', 'unknown_number'];

    public function __construct(
        public bool $allow_flashcall = false,
        public bool $current_number = false,
        public bool $allow_app_hash = false,
        public bool $allow_missed_call = false,
        public bool $allow_firebase = false,
        public bool $unknown_number = false,
        public ?array $logout_tokens = null,
        public ?string $token = null,
        public ?bool $app_sandbox = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputSimStatus $sim_status = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_flashcall: (bool) ($data['allow_flashcall'] ?? false),
            current_number: (bool) ($data['current_number'] ?? false),
            allow_app_hash: (bool) ($data['allow_app_hash'] ?? false),
            allow_missed_call: (bool) ($data['allow_missed_call'] ?? false),
            allow_firebase: (bool) ($data['allow_firebase'] ?? false),
            unknown_number: (bool) ($data['unknown_number'] ?? false),
            logout_tokens: isset($data['logout_tokens']) ? Hydrator::deep($data['logout_tokens']) : null,
            token: isset($data['token']) ? (string) $data['token'] : null,
            app_sandbox: isset($data['app_sandbox']) ? (bool) $data['app_sandbox'] : null,
            sim_status: isset($data['sim_status']) ? Hydrator::object($data['sim_status'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSimStatus::class) : null,
        );
    }
}
