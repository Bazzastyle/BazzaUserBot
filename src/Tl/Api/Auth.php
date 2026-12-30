<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "auth" (layer 239), tipizzati. Wrapper di $api->auth->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Auth
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * You cannot use this method directly, use the phoneLogin method instead (see
     *     https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.sendCode.html
     *
     * @param Type\CodeSettings|array $settings Settings for the code type to send
     * @param string|null $phone_number Phone number in international format
     * @param int|null $api_id Application identifier (see [App
     *     configuration](https://core.telegram.org/myapp))
     * @param string|null $api_hash Application secret hash (see [App
     *     configuration](https://core.telegram.org/myapp))
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\SentCode
     */
    public function sendCode(
        \Bazzastyle\BazzaUserBot\Tl\Type\CodeSettings|array $settings,
        string|null $phone_number = null,
        int|null $api_id = null,
        string|null $api_hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
    {
        $_args = ['settings' => $settings];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($api_id !== null) {
            $_args['api_id'] = $api_id;
        }
        if ($api_hash !== null) {
            $_args['api_hash'] = $api_hash;
        }

        return Hydrator::object($this->mp->auth->sendCode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class);
    }

    /**
     * You cannot use this method directly, use the completeSignup method instead (see
     *     https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.signUp.html
     *
     * @param bool|null $no_joined_notifications If set, users on Telegram that have already added
     *     `phone_number` to their contacts will *not* receive
     *     signup notifications about this user.
     * @param bool|null $auto_code_entry
     * @param string|null $phone_number Phone number in the international format
     * @param string|null $phone_code_hash SMS-message ID
     * @param string|null $first_name New user first name
     * @param string|null $last_name New user last name
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function signUp(
        bool|null $no_joined_notifications = null,
        bool|null $auto_code_entry = null,
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        string|null $first_name = null,
        string|null $last_name = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = [];
        if ($no_joined_notifications !== null) {
            $_args['no_joined_notifications'] = $no_joined_notifications;
        }
        if ($auto_code_entry !== null) {
            $_args['auto_code_entry'] = $auto_code_entry;
        }
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($first_name !== null) {
            $_args['first_name'] = $first_name;
        }
        if ($last_name !== null) {
            $_args['last_name'] = $last_name;
        }

        return Hydrator::object($this->mp->auth->signUp(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * You cannot use this method directly, use the completePhoneLogin method instead (see
     *     https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.signIn.html
     *
     * @param bool|null $auto_code_entry
     * @param string|null $phone_number Phone number in the international format
     * @param string|null $phone_code_hash SMS-message ID, obtained from
     *     [auth.sendCode](https://docs.madelineproto.xyz/API_docs/methods/auth.sendCode.html)
     * @param string|null $phone_code Valid numerical code from the SMS-message
     * @param Type\EmailVerification|array|null $email_verification Email verification code or token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function signIn(
        bool|null $auto_code_entry = null,
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        string|null $phone_code = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerification|array|null $email_verification = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = [];
        if ($auto_code_entry !== null) {
            $_args['auto_code_entry'] = $auto_code_entry;
        }
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($phone_code !== null) {
            $_args['phone_code'] = $phone_code;
        }
        if ($email_verification !== null) {
            $_args['email_verification'] = $email_verification;
        }

        return Hydrator::object($this->mp->auth->signIn(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * You cannot use this method directly, use the logout method instead (see
     *     https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.logOut.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\LoggedOut
     */
    public function logOut(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoggedOut
    {
        $_args = [];

        return Hydrator::object($this->mp->auth->logOut(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoggedOut::class);
    }

    /**
     * Terminates all user's authorized sessions except for the current one.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.resetAuthorizations.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetAuthorizations(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->auth->resetAuthorizations(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * You cannot use this method directly, use $MadelineProto->exportAuthorization() instead, see
     *     https://docs.madelineproto.xyz/docs/LOGIN.html
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.exportAuthorization.html
     *
     * @param int|null $dc_id Number of a target data-center
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\ExportedAuthorization
     */
    public function exportAuthorization(
        int|null $dc_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\ExportedAuthorization
    {
        $_args = [];
        if ($dc_id !== null) {
            $_args['dc_id'] = $dc_id;
        }

        return Hydrator::object($this->mp->auth->exportAuthorization(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\ExportedAuthorization::class);
    }

    /**
     * You cannot use this method directly, use $MadelineProto->importAuthorization($authorization)
     *     instead, see https://docs.madelineproto.xyz/docs/LOGIN.html
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.importAuthorization.html
     *
     * @param int|null $id User ID
     * @param string|null $bytes Authorization key
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function importAuthorization(
        int|null $id = null,
        string|null $bytes = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($bytes !== null) {
            $_args['bytes'] = $bytes;
        }

        return Hydrator::object($this->mp->auth->importAuthorization(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * You cannot use this method directly, instead modify the PFS and
     *     default_temp_auth_key_expires_in settings, see
     *     https://docs.madelineproto.xyz/docs/SETTINGS.html for more info
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.bindTempAuthKey.html
     *
     * @param int|null $perm_auth_key_id Permanent auth_key_id to bind to
     * @param int|null $nonce Random long from [Binding message contents](#binding-message-contents)
     * @param int|null $expires_at Unix timestamp to invalidate temporary key, see [Binding message
     *     contents](#binding-message-contents)
     * @param string|null $encrypted_message See [Generating
     *     encrypted_message](#generating-encrypted-message)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function bindTempAuthKey(
        int|null $perm_auth_key_id = null,
        int|null $nonce = null,
        int|null $expires_at = null,
        string|null $encrypted_message = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($perm_auth_key_id !== null) {
            $_args['perm_auth_key_id'] = $perm_auth_key_id;
        }
        if ($nonce !== null) {
            $_args['nonce'] = $nonce;
        }
        if ($expires_at !== null) {
            $_args['expires_at'] = $expires_at;
        }
        if ($encrypted_message !== null) {
            $_args['encrypted_message'] = $encrypted_message;
        }

        return (bool) $this->mp->auth->bindTempAuthKey(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * You cannot use this method directly, use the botLogin method instead (see
     *     https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.importBotAuthorization.html
     *
     * @param int|null $flags
     * @param int|null $api_id Application identifier (see. [App
     *     configuration](https://core.telegram.org/myapp))
     * @param string|null $api_hash Application identifier hash (see. [App
     *     configuration](https://core.telegram.org/myapp))
     * @param string|null $bot_auth_token Bot token (see [bots](https://core.telegram.org/bots))
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function importBotAuthorization(
        int|null $flags = null,
        int|null $api_id = null,
        string|null $api_hash = null,
        string|null $bot_auth_token = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = [];
        if ($flags !== null) {
            $_args['flags'] = $flags;
        }
        if ($api_id !== null) {
            $_args['api_id'] = $api_id;
        }
        if ($api_hash !== null) {
            $_args['api_hash'] = $api_hash;
        }
        if ($bot_auth_token !== null) {
            $_args['bot_auth_token'] = $bot_auth_token;
        }

        return Hydrator::object($this->mp->auth->importBotAuthorization(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * You cannot use this method directly, use the complete2falogin method instead (see
     *     https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.checkPassword.html
     *
     * @param Type\InputCheckPasswordSRP|array $password The account's password (see
     *     [SRP](https://core.telegram.org/api/srp))
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function checkPassword(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array $password,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = ['password' => $password];

        return Hydrator::object($this->mp->auth->checkPassword(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * Request recovery code of a [2FA password](https://core.telegram.org/api/srp), only for
     *     accounts with a [recovery email
     *     configured](https://core.telegram.org/api/srp#email-verification).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.requestPasswordRecovery.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\PasswordRecovery
     */
    public function requestPasswordRecovery(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\PasswordRecovery
    {
        $_args = [];

        return Hydrator::object($this->mp->auth->requestPasswordRecovery(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\PasswordRecovery::class);
    }

    /**
     * Reset the [2FA password](https://core.telegram.org/api/srp) using the recovery code sent
     *     using
     *     [auth.requestPasswordRecovery](https://docs.madelineproto.xyz/API_docs/methods/auth.requestPasswordRecovery.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.recoverPassword.html
     *
     * @param string|null $code Code received via email
     * @param Type\Account\PasswordInputSettings|array|null $new_settings New password
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function recoverPassword(
        string|null $code = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasswordInputSettings|array|null $new_settings = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = [];
        if ($code !== null) {
            $_args['code'] = $code;
        }
        if ($new_settings !== null) {
            $_args['new_settings'] = $new_settings;
        }

        return Hydrator::object($this->mp->auth->recoverPassword(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * Resend the login code via another medium, the phone code type is determined by the return
     *     value of the previous auth.sendCode/auth.resendCode: see
     *     [login](https://core.telegram.org/api/auth) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.resendCode.html
     *
     * @param string|null $phone_number The phone number
     * @param string|null $phone_code_hash The phone code hash obtained from
     *     [auth.sendCode](https://docs.madelineproto.xyz/API_docs/methods/auth.sendCode.html)
     * @param string|null $reason Official clients only, used if the device integrity verification
     *     failed, and no secret could be obtained to invoke
     *     [auth.requestFirebaseSms](https://docs.madelineproto.xyz/API_docs/methods/auth.requestFirebaseSms.html):
     *     in this case, the device integrity verification failure reason must be
     *     passed here.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\SentCode
     */
    public function resendCode(
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        string|null $reason = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
    {
        $_args = [];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($reason !== null) {
            $_args['reason'] = $reason;
        }

        return Hydrator::object($this->mp->auth->resendCode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class);
    }

    /**
     * Cancel the login verification code
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.cancelCode.html
     *
     * @param string|null $phone_number Phone number
     * @param string|null $phone_code_hash Phone code hash from
     *     [auth.sendCode](https://docs.madelineproto.xyz/API_docs/methods/auth.sendCode.html)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function cancelCode(
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }

        return (bool) $this->mp->auth->cancelCode(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Delete all temporary authorization keys **except for** the ones specified
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.dropTempAuthKeys.html
     *
     * @param list<int>|null $except_auth_keys The auth keys that **shouldn't** be dropped.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function dropTempAuthKeys(
        array|null $except_auth_keys = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($except_auth_keys !== null) {
            $_args['except_auth_keys'] = $except_auth_keys;
        }

        return (bool) $this->mp->auth->dropTempAuthKeys(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Generate a login token, for [login via QR code](https://core.telegram.org/api/qr-login).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.exportLoginToken.html
     *
     * @param int|null $api_id Application identifier (see. [App
     *     configuration](https://core.telegram.org/myapp))
     * @param string|null $api_hash Application identifier hash (see. [App
     *     configuration](https://core.telegram.org/myapp))
     * @param list<int>|null $except_ids List of already logged-in user IDs, to prevent logging in twice
     *     with the same user
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\LoginToken
     */
    public function exportLoginToken(
        int|null $api_id = null,
        string|null $api_hash = null,
        array|null $except_ids = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoginToken
    {
        $_args = [];
        if ($api_id !== null) {
            $_args['api_id'] = $api_id;
        }
        if ($api_hash !== null) {
            $_args['api_hash'] = $api_hash;
        }
        if ($except_ids !== null) {
            $_args['except_ids'] = $except_ids;
        }

        return Hydrator::object($this->mp->auth->exportLoginToken(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoginToken::class);
    }

    /**
     * Login using a redirected login token, generated in case of DC mismatch during [QR code
     *     login](https://core.telegram.org/api/qr-login).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.importLoginToken.html
     *
     * @param string|null $token Login token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\LoginToken
     */
    public function importLoginToken(
        string|null $token = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoginToken
    {
        $_args = [];
        if ($token !== null) {
            $_args['token'] = $token;
        }

        return Hydrator::object($this->mp->auth->importLoginToken(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoginToken::class);
    }

    /**
     * Accept QR code login token, logging in the app that generated it.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.acceptLoginToken.html
     *
     * @param string|null $token Login token embedded in QR code, for more info, see [login via QR
     *     code](https://core.telegram.org/api/qr-login).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Authorization
     */
    public function acceptLoginToken(
        string|null $token = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Authorization
    {
        $_args = [];
        if ($token !== null) {
            $_args['token'] = $token;
        }

        return Hydrator::object($this->mp->auth->acceptLoginToken(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Authorization::class);
    }

    /**
     * Check if the [2FA recovery code](https://core.telegram.org/api/srp) sent using
     *     [auth.requestPasswordRecovery](https://docs.madelineproto.xyz/API_docs/methods/auth.requestPasswordRecovery.html)
     *     is valid, before passing it to
     *     [auth.recoverPassword](https://docs.madelineproto.xyz/API_docs/methods/auth.recoverPassword.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.checkRecoveryPassword.html
     *
     * @param string|null $code Code received via email
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function checkRecoveryPassword(
        string|null $code = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($code !== null) {
            $_args['code'] = $code;
        }

        return (bool) $this->mp->auth->checkRecoveryPassword(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Login by importing an authorization token
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.importWebTokenAuthorization.html
     *
     * @param int|null $api_id [API ID](https://core.telegram.org/api/obtaining_api_id)
     * @param string|null $api_hash [API hash](https://core.telegram.org/api/obtaining_api_id)
     * @param string|null $web_auth_token The authorization token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function importWebTokenAuthorization(
        int|null $api_id = null,
        string|null $api_hash = null,
        string|null $web_auth_token = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = [];
        if ($api_id !== null) {
            $_args['api_id'] = $api_id;
        }
        if ($api_hash !== null) {
            $_args['api_hash'] = $api_hash;
        }
        if ($web_auth_token !== null) {
            $_args['web_auth_token'] = $web_auth_token;
        }

        return Hydrator::object($this->mp->auth->importWebTokenAuthorization(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * Request an SMS code via Firebase.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.requestFirebaseSms.html
     *
     * @param string|null $phone_number Phone number
     * @param string|null $phone_code_hash Phone code hash returned by
     *     [auth.sendCode](https://docs.madelineproto.xyz/API_docs/methods/auth.sendCode.html)
     * @param string|null $safety_net_token On Android, a JWS object obtained as described in the [auth
     *     documentation »](https://core.telegram.org/api/auth)
     * @param string|null $play_integrity_token On Android, an object obtained as described in the [auth
     *     documentation »](https://core.telegram.org/api/auth)
     * @param string|null $ios_push_secret Secret token received via an apple push notification
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function requestFirebaseSms(
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        string|null $safety_net_token = null,
        string|null $play_integrity_token = null,
        string|null $ios_push_secret = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($safety_net_token !== null) {
            $_args['safety_net_token'] = $safety_net_token;
        }
        if ($play_integrity_token !== null) {
            $_args['play_integrity_token'] = $play_integrity_token;
        }
        if ($ios_push_secret !== null) {
            $_args['ios_push_secret'] = $ios_push_secret;
        }

        return (bool) $this->mp->auth->requestFirebaseSms(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Reset the [login email »](https://core.telegram.org/api/auth#email-verification).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.resetLoginEmail.html
     *
     * @param string|null $phone_number Phone number of the account
     * @param string|null $phone_code_hash Phone code hash, obtained as described in the [documentation
     *     »](https://core.telegram.org/api/auth)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\SentCode
     */
    public function resetLoginEmail(
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
    {
        $_args = [];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }

        return Hydrator::object($this->mp->auth->resetLoginEmail(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class);
    }

    /**
     * Official apps only, reports that the SMS authentication code wasn't delivered.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.reportMissingCode.html
     *
     * @param string|null $phone_number Phone number where we were supposed to receive the code
     * @param string|null $phone_code_hash The phone code hash obtained from
     *     [auth.sendCode](https://docs.madelineproto.xyz/API_docs/methods/auth.sendCode.html)
     * @param string|null $mnc [MNC](https://en.wikipedia.org/wiki/Mobile_country_code) of the current
     *     network operator.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportMissingCode(
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        string|null $mnc = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($mnc !== null) {
            $_args['mnc'] = $mnc;
        }

        return (bool) $this->mp->auth->reportMissingCode(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * auth.checkPaidAuth parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.checkPaidAuth.html
     *
     * @param string|null $phone_number
     * @param string|null $phone_code_hash
     * @param int|null $form_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\SentCode
     */
    public function checkPaidAuth(
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        int|null $form_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
    {
        $_args = [];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($form_id !== null) {
            $_args['form_id'] = $form_id;
        }

        return Hydrator::object($this->mp->auth->checkPaidAuth(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class);
    }

    /**
     * auth.initPasskeyLogin parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.initPasskeyLogin.html
     *
     * @param int|null $api_id
     * @param string|null $api_hash
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\PasskeyLoginOptions
     */
    public function initPasskeyLogin(
        int|null $api_id = null,
        string|null $api_hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\PasskeyLoginOptions
    {
        $_args = [];
        if ($api_id !== null) {
            $_args['api_id'] = $api_id;
        }
        if ($api_hash !== null) {
            $_args['api_hash'] = $api_hash;
        }

        return Hydrator::object($this->mp->auth->initPasskeyLogin(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\PasskeyLoginOptions::class);
    }

    /**
     * auth.finishPasskeyLogin parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.finishPasskeyLogin.html
     *
     * @param Type\InputPasskeyCredential|array $credential
     * @param int|null $from_dc_id
     * @param int|null $from_auth_key_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function finishPasskeyLogin(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPasskeyCredential|array $credential,
        int|null $from_dc_id = null,
        int|null $from_auth_key_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = ['credential' => $credential];
        if ($from_dc_id !== null) {
            $_args['from_dc_id'] = $from_dc_id;
        }
        if ($from_auth_key_id !== null) {
            $_args['from_auth_key_id'] = $from_auth_key_id;
        }

        return Hydrator::object($this->mp->auth->finishPasskeyLogin(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * auth.cancelWebTokenAuthorization parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.cancelWebTokenAuthorization.html
     *
     * @param string|null $web_auth_token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function cancelWebTokenAuthorization(
        string|null $web_auth_token = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($web_auth_token !== null) {
            $_args['web_auth_token'] = $web_auth_token;
        }

        return (bool) $this->mp->auth->cancelWebTokenAuthorization(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * auth.initFirebasePnvLogin parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.initFirebasePnvLogin.html
     *
     * @param list<int>|null $except_ids
     * @param int|null $api_id
     * @param string|null $api_hash
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\FirebasePnvIntent
     */
    public function initFirebasePnvLogin(
        array|null $except_ids = null,
        int|null $api_id = null,
        string|null $api_hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\FirebasePnvIntent
    {
        $_args = [];
        if ($except_ids !== null) {
            $_args['except_ids'] = $except_ids;
        }
        if ($api_id !== null) {
            $_args['api_id'] = $api_id;
        }
        if ($api_hash !== null) {
            $_args['api_hash'] = $api_hash;
        }

        return Hydrator::object($this->mp->auth->initFirebasePnvLogin(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\FirebasePnvIntent::class);
    }

    /**
     * auth.finishFirebasePnvLogin parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.finishFirebasePnvLogin.html
     *
     * @param string|null $google_token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function finishFirebasePnvLogin(
        string|null $google_token = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = [];
        if ($google_token !== null) {
            $_args['google_token'] = $google_token;
        }

        return Hydrator::object($this->mp->auth->finishFirebasePnvLogin(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }

    /**
     * auth.firebasePnvSignUp parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/auth.firebasePnvSignUp.html
     *
     * @param bool|null $no_joined_notifications
     * @param string|null $first_name
     * @param string|null $last_name
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\Authorization
     */
    public function firebasePnvSignUp(
        bool|null $no_joined_notifications = null,
        string|null $first_name = null,
        string|null $last_name = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
    {
        $_args = [];
        if ($no_joined_notifications !== null) {
            $_args['no_joined_notifications'] = $no_joined_notifications;
        }
        if ($first_name !== null) {
            $_args['first_name'] = $first_name;
        }
        if ($last_name !== null) {
            $_args['last_name'] = $last_name;
        }

        return Hydrator::object($this->mp->auth->firebasePnvSignUp(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class);
    }
}
