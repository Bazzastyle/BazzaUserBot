<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "account" (layer 239), tipizzati. Wrapper di $api->account->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Account
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Register device to receive [PUSH notifications](https://core.telegram.org/api/push-updates)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.registerDevice.html
     *
     * @param bool|null $no_muted Avoid receiving (silent and invisible background) notifications.
     *     Useful to save battery.
     * @param int|null $token_type Device token type, see [PUSH
     *     updates](https://core.telegram.org/api/push-updates#subscribing-to-notifications)
     *     for the possible values.
     * @param string|null $token Device token, see [PUSH
     *     updates](https://core.telegram.org/api/push-updates#subscribing-to-notifications)
     *     for the possible values.
     * @param bool|null $app_sandbox If
     *     [(boolTrue)](https://docs.madelineproto.xyz/API_docs/constructors/boolTrue.html)
     *     is transmitted, a sandbox-certificate will be used during
     *     transmission.
     * @param string|null $secret For FCM and APNS VoIP, optional encryption key used to encrypt push
     *     notifications
     * @param list<int>|null $other_uids List of user identifiers of other users currently using the
     *     client
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function registerDevice(
        bool|null $no_muted = null,
        int|null $token_type = null,
        string|null $token = null,
        bool|null $app_sandbox = null,
        string|null $secret = null,
        array|null $other_uids = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($no_muted !== null) {
            $_args['no_muted'] = $no_muted;
        }
        if ($token_type !== null) {
            $_args['token_type'] = $token_type;
        }
        if ($token !== null) {
            $_args['token'] = $token;
        }
        if ($app_sandbox !== null) {
            $_args['app_sandbox'] = $app_sandbox;
        }
        if ($secret !== null) {
            $_args['secret'] = $secret;
        }
        if ($other_uids !== null) {
            $_args['other_uids'] = $other_uids;
        }

        return (bool) $this->mp->account->registerDevice(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Deletes a device by its token, stops sending PUSH-notifications to it.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.unregisterDevice.html
     *
     * @param int|null $token_type Device token type, see [PUSH
     *     updates](https://core.telegram.org/api/push-updates#subscribing-to-notifications)
     *     for the possible values.
     * @param string|null $token Device token, see [PUSH
     *     updates](https://core.telegram.org/api/push-updates#subscribing-to-notifications)
     *     for the possible values.
     * @param list<int>|null $other_uids List of user identifiers of other users currently using the
     *     client
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function unregisterDevice(
        int|null $token_type = null,
        string|null $token = null,
        array|null $other_uids = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($token_type !== null) {
            $_args['token_type'] = $token_type;
        }
        if ($token !== null) {
            $_args['token'] = $token;
        }
        if ($other_uids !== null) {
            $_args['other_uids'] = $other_uids;
        }

        return (bool) $this->mp->account->unregisterDevice(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Edits notification settings from a given user/group, from all users/all groups.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateNotifySettings.html
     *
     * @param Type\InputNotifyPeer|array $peer Notification source
     * @param Type\InputPeerNotifySettings|array $settings Notification settings
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateNotifySettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputNotifyPeer|array $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPeerNotifySettings|array $settings,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'settings' => $settings];

        return (bool) $this->mp->account->updateNotifySettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Gets current notification settings for a given user/group, from all users/all groups.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getNotifySettings.html
     *
     * @param Type\InputNotifyPeer|array $peer Notification source
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\PeerNotifySettings
     */
    public function getNotifySettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputNotifyPeer|array $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->account->getNotifySettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class);
    }

    /**
     * Resets all notification settings from users and groups.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.resetNotifySettings.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetNotifySettings(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->resetNotifySettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Updates user profile.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateProfile.html
     *
     * @param string|null $first_name New user first name
     * @param string|null $last_name New user last name
     * @param string|null $about New bio
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function updateProfile(
        string|null $first_name = null,
        string|null $last_name = null,
        string|null $about = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = [];
        if ($first_name !== null) {
            $_args['first_name'] = $first_name;
        }
        if ($last_name !== null) {
            $_args['last_name'] = $last_name;
        }
        if ($about !== null) {
            $_args['about'] = $about;
        }

        return Hydrator::object($this->mp->account->updateProfile(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * Updates online user status.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateStatus.html
     *
     * @param bool|null $offline If
     *     [(boolTrue)](https://docs.madelineproto.xyz/API_docs/constructors/boolTrue.html)
     *     is transmitted, user status will change to
     *     [(userStatusOffline)](https://docs.madelineproto.xyz/API_docs/constructors/userStatusOffline.html).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateStatus(
        bool|null $offline = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($offline !== null) {
            $_args['offline'] = $offline;
        }

        return (bool) $this->mp->account->updateStatus(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Returns a list of available [wallpapers](https://core.telegram.org/api/wallpapers).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getWallPapers.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\WallPapers
     */
    public function getWallPapers(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\WallPapers
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getWallPapers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\WallPapers::class);
    }

    /**
     * Report a peer for violation of telegram's Terms of Service
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.reportPeer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer to report
     * @param Type\ReportReason|array $reason The reason why this peer is being reported
     * @param string|null $message Comment for report moderation
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportPeer(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\ReportReason|array $reason,
        string|null $message = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'reason' => $reason];
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return (bool) $this->mp->account->reportPeer(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Validates a username and checks availability.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.checkUsername.html
     *
     * @param string|null $username username Accepted characters: A-z (case-insensitive), 0-9 and
     *     underscores. Length: 5-32 characters.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function checkUsername(
        string|null $username = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return (bool) $this->mp->account->checkUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Changes username for the current user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateUsername.html
     *
     * @param string|null $username username or empty string if username is to be removed Accepted
     *     characters: a-z (case-insensitive), 0-9 and underscores. Length:
     *     5-32 characters.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function updateUsername(
        string|null $username = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = [];
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return Hydrator::object($this->mp->account->updateUsername(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * Get privacy settings of current account
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getPrivacy.html
     *
     * @param Type\InputPrivacyKey|array $key Peer category whose privacy settings should be fetched
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\PrivacyRules
     */
    public function getPrivacy(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyKey|array $key,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\PrivacyRules
    {
        $_args = ['key' => $key];

        return Hydrator::object($this->mp->account->getPrivacy(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\PrivacyRules::class);
    }

    /**
     * Change privacy settings of current account
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.setPrivacy.html
     *
     * @param Type\InputPrivacyKey|array $key New privacy rule
     * @param list<Type\InputPrivacyRule>|null $rules Peers to which the privacy rule will apply.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\PrivacyRules
     */
    public function setPrivacy(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyKey|array $key,
        array|null $rules = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\PrivacyRules
    {
        $_args = ['key' => $key];
        if ($rules !== null) {
            $_args['rules'] = $rules;
        }

        return Hydrator::object($this->mp->account->setPrivacy(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\PrivacyRules::class);
    }

    /**
     * Delete the user's account from the telegram servers.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.deleteAccount.html
     *
     * @param string|null $reason Why is the account being deleted, can be empty
     * @param Type\InputCheckPasswordSRP|array|null $password [2FA
     *     password](https://core.telegram.org/api/srp):
     *     this field can be omitted even for
     *     accounts with 2FA enabled: in this case
     *     account account deletion will be delayed
     *     by 7 days [as specified in the docs
     *     »](https://core.telegram.org/api/account-deletion)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteAccount(
        string|null $reason = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array|null $password = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($reason !== null) {
            $_args['reason'] = $reason;
        }
        if ($password !== null) {
            $_args['password'] = $password;
        }

        return (bool) $this->mp->account->deleteAccount(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get days to live of account
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getAccountTTL.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\AccountDaysTTL
     */
    public function getAccountTTL(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\AccountDaysTTL
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getAccountTTL(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\AccountDaysTTL::class);
    }

    /**
     * Set account self-destruction period
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.setAccountTTL.html
     *
     * @param Type\AccountDaysTTL|array $ttl Time to live in days
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setAccountTTL(
        \Bazzastyle\BazzaUserBot\Tl\Type\AccountDaysTTL|array $ttl,
        array $_extra = [],
    ): bool
    {
        $_args = ['ttl' => $ttl];

        return (bool) $this->mp->account->setAccountTTL(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Verify a new phone number to associate to the current account
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.sendChangePhoneCode.html
     *
     * @param Type\CodeSettings|array $settings Phone code settings
     * @param string|null $phone_number New phone number
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\SentCode
     */
    public function sendChangePhoneCode(
        \Bazzastyle\BazzaUserBot\Tl\Type\CodeSettings|array $settings,
        string|null $phone_number = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
    {
        $_args = ['settings' => $settings];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }

        return Hydrator::object($this->mp->account->sendChangePhoneCode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class);
    }

    /**
     * Change the phone number of the current account
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.changePhone.html
     *
     * @param string|null $phone_number New phone number
     * @param string|null $phone_code_hash Phone code hash received when calling
     *     [account.sendChangePhoneCode](https://docs.madelineproto.xyz/API_docs/methods/account.sendChangePhoneCode.html)
     * @param string|null $phone_code Phone code received when calling
     *     [account.sendChangePhoneCode](https://docs.madelineproto.xyz/API_docs/methods/account.sendChangePhoneCode.html)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function changePhone(
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        string|null $phone_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = [];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($phone_code !== null) {
            $_args['phone_code'] = $phone_code;
        }

        return Hydrator::object($this->mp->account->changePhone(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * When client-side passcode lock feature is enabled, will not show message texts in incoming
     *     [PUSH notifications](https://core.telegram.org/api/push-updates).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateDeviceLocked.html
     *
     * @param int|null $period Inactivity period after which to start hiding message texts in [PUSH
     *     notifications](https://core.telegram.org/api/push-updates).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateDeviceLocked(
        int|null $period = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($period !== null) {
            $_args['period'] = $period;
        }

        return (bool) $this->mp->account->updateDeviceLocked(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get logged-in sessions
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getAuthorizations.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\Authorizations
     */
    public function getAuthorizations(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\Authorizations
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getAuthorizations(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\Authorizations::class);
    }

    /**
     * Log out an active [authorized session](https://core.telegram.org/api/auth) by its hash
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.resetAuthorization.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     Session hash
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetAuthorization(
        int|null $hash = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return (bool) $this->mp->account->resetAuthorization(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Obtain configuration for two-factor authorization with password
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getPassword.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\Password
     */
    public function getPassword(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\Password
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getPassword(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\Password::class);
    }

    /**
     * You cannot use this method directly; use $MadelineProto->update2fa($params), instead (see
     *     https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getPasswordSettings.html
     *
     * @param Type\InputCheckPasswordSRP|array $password The password (see
     *     [SRP](https://core.telegram.org/api/srp))
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\PasswordSettings
     */
    public function getPasswordSettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array $password,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasswordSettings
    {
        $_args = ['password' => $password];

        return Hydrator::object($this->mp->account->getPasswordSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasswordSettings::class);
    }

    /**
     * You cannot use this method directly; use $MadelineProto->update2fa($params), instead (see
     *     https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updatePasswordSettings.html
     *
     * @param Type\InputCheckPasswordSRP|array $password The old password (see
     *     [SRP](https://core.telegram.org/api/srp))
     * @param Type\Account\PasswordInputSettings|array $new_settings The new password (see
     *     [SRP](https://core.telegram.org/api/srp))
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updatePasswordSettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array $password,
        \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasswordInputSettings|array $new_settings,
        array $_extra = [],
    ): bool
    {
        $_args = ['password' => $password, 'new_settings' => $new_settings];

        return (bool) $this->mp->account->updatePasswordSettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Send confirmation code to cancel account deletion, for more info [click here
     *     »](https://core.telegram.org/api/account-deletion)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.sendConfirmPhoneCode.html
     *
     * @param Type\CodeSettings|array $settings Phone code settings
     * @param string|null $hash The hash from the service notification, for more info [click here
     *     »](https://core.telegram.org/api/account-deletion)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\SentCode
     */
    public function sendConfirmPhoneCode(
        \Bazzastyle\BazzaUserBot\Tl\Type\CodeSettings|array $settings,
        string|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
    {
        $_args = ['settings' => $settings];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->sendConfirmPhoneCode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class);
    }

    /**
     * Confirm a phone number to cancel account deletion, for more info [click here
     *     »](https://core.telegram.org/api/account-deletion)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.confirmPhone.html
     *
     * @param string|null $phone_code_hash Phone code hash, for more info [click here
     *     »](https://core.telegram.org/api/account-deletion)
     * @param string|null $phone_code SMS code, for more info [click here
     *     »](https://core.telegram.org/api/account-deletion)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function confirmPhone(
        string|null $phone_code_hash = null,
        string|null $phone_code = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($phone_code !== null) {
            $_args['phone_code'] = $phone_code;
        }

        return (bool) $this->mp->account->confirmPhone(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get temporary payment password
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getTmpPassword.html
     *
     * @param Type\InputCheckPasswordSRP|array $password SRP password parameters
     * @param int|null $period Time during which the temporary password will be valid, in seconds;
     *     should be between 60 and 86400
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\TmpPassword
     */
    public function getTmpPassword(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array $password,
        int|null $period = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\TmpPassword
    {
        $_args = ['password' => $password];
        if ($period !== null) {
            $_args['period'] = $period;
        }

        return Hydrator::object($this->mp->account->getTmpPassword(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\TmpPassword::class);
    }

    /**
     * Get web [login widget](https://core.telegram.org/widgets/login) authorizations
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getWebAuthorizations.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\WebAuthorizations
     */
    public function getWebAuthorizations(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebAuthorizations
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getWebAuthorizations(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebAuthorizations::class);
    }

    /**
     * Log out an active web [telegram login](https://core.telegram.org/widgets/login) session
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.resetWebAuthorization.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Session](https://docs.madelineproto.xyz/API_docs/constructors/webAuthorization.html)
     *     hash
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetWebAuthorization(
        int|null $hash = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return (bool) $this->mp->account->resetWebAuthorization(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Reset all active web [telegram login](https://core.telegram.org/widgets/login) sessions
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.resetWebAuthorizations.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetWebAuthorizations(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->resetWebAuthorizations(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get all saved [Telegram Passport](https://core.telegram.org/passport) documents, [for more
     *     info see the passport docs »](https://core.telegram.org/passport/encryption#encryption)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getAllSecureValues.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\SecureValue>
     */
    public function getAllSecureValues(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->account->getAllSecureValues(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\SecureValue::class);
    }

    /**
     * Get saved [Telegram Passport](https://core.telegram.org/passport) document, [for more info
     *     see the passport docs »](https://core.telegram.org/passport/encryption#encryption)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getSecureValue.html
     *
     * @param list<Type\SecureValueType>|null $types Requested value types
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\SecureValue>
     */
    public function getSecureValue(
        array|null $types = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($types !== null) {
            $_args['types'] = $types;
        }

        return Hydrator::list($this->mp->account->getSecureValue(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\SecureValue::class);
    }

    /**
     * Securely save [Telegram Passport](https://core.telegram.org/passport) document, [for more
     *     info see the passport docs »](https://core.telegram.org/passport/encryption#encryption)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.saveSecureValue.html
     *
     * @param Type\InputSecureValue|array $value Secure value, [for more info see the passport docs
     *     »](https://core.telegram.org/passport/encryption#encryption)
     * @param int|null $secure_secret_id Passport secret hash, [for more info see the passport docs
     *     »](https://core.telegram.org/passport/encryption#encryption)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\SecureValue
     */
    public function saveSecureValue(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureValue|array $value,
        int|null $secure_secret_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\SecureValue
    {
        $_args = ['value' => $value];
        if ($secure_secret_id !== null) {
            $_args['secure_secret_id'] = $secure_secret_id;
        }

        return Hydrator::object($this->mp->account->saveSecureValue(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\SecureValue::class);
    }

    /**
     * Delete stored [Telegram Passport](https://core.telegram.org/passport) documents, [for more
     *     info see the passport docs »](https://core.telegram.org/passport/encryption#encryption)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.deleteSecureValue.html
     *
     * @param list<Type\SecureValueType>|null $types Document types to delete
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteSecureValue(
        array|null $types = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($types !== null) {
            $_args['types'] = $types;
        }

        return (bool) $this->mp->account->deleteSecureValue(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Returns a Telegram Passport authorization form for sharing data with a service
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getAuthorizationForm.html
     *
     * @param int|null $bot_id User identifier of the service's bot
     * @param string|null $scope Telegram Passport element types requested by the service
     * @param string|null $public_key Service's public key
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\AuthorizationForm
     */
    public function getAuthorizationForm(
        int|null $bot_id = null,
        string|null $scope = null,
        string|null $public_key = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\AuthorizationForm
    {
        $_args = [];
        if ($bot_id !== null) {
            $_args['bot_id'] = $bot_id;
        }
        if ($scope !== null) {
            $_args['scope'] = $scope;
        }
        if ($public_key !== null) {
            $_args['public_key'] = $public_key;
        }

        return Hydrator::object($this->mp->account->getAuthorizationForm(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\AuthorizationForm::class);
    }

    /**
     * Sends a Telegram Passport authorization form, effectively sharing data with the service
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.acceptAuthorization.html
     *
     * @param Type\SecureCredentialsEncrypted|array $credentials Encrypted values
     * @param int|null $bot_id Bot ID
     * @param string|null $scope Telegram Passport element types requested by the service
     * @param string|null $public_key Service's public key
     * @param list<Type\SecureValueHash>|null $value_hashes Types of values sent and their hashes
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function acceptAuthorization(
        \Bazzastyle\BazzaUserBot\Tl\Type\SecureCredentialsEncrypted|array $credentials,
        int|null $bot_id = null,
        string|null $scope = null,
        string|null $public_key = null,
        array|null $value_hashes = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['credentials' => $credentials];
        if ($bot_id !== null) {
            $_args['bot_id'] = $bot_id;
        }
        if ($scope !== null) {
            $_args['scope'] = $scope;
        }
        if ($public_key !== null) {
            $_args['public_key'] = $public_key;
        }
        if ($value_hashes !== null) {
            $_args['value_hashes'] = $value_hashes;
        }

        return (bool) $this->mp->account->acceptAuthorization(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Send the verification phone code for telegram [passport](https://core.telegram.org/passport).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.sendVerifyPhoneCode.html
     *
     * @param Type\CodeSettings|array $settings Phone code settings
     * @param string|null $phone_number The phone number to verify
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\SentCode
     */
    public function sendVerifyPhoneCode(
        \Bazzastyle\BazzaUserBot\Tl\Type\CodeSettings|array $settings,
        string|null $phone_number = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
    {
        $_args = ['settings' => $settings];
        if ($phone_number !== null) {
            $_args['phone_number'] = $phone_number;
        }

        return Hydrator::object($this->mp->account->sendVerifyPhoneCode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class);
    }

    /**
     * Verify a phone number for telegram [passport](https://core.telegram.org/passport).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.verifyPhone.html
     *
     * @param string|null $phone_number Phone number
     * @param string|null $phone_code_hash Phone code hash received from the call to
     *     [account.sendVerifyPhoneCode](https://docs.madelineproto.xyz/API_docs/methods/account.sendVerifyPhoneCode.html)
     * @param string|null $phone_code Code received after the call to
     *     [account.sendVerifyPhoneCode](https://docs.madelineproto.xyz/API_docs/methods/account.sendVerifyPhoneCode.html)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function verifyPhone(
        string|null $phone_number = null,
        string|null $phone_code_hash = null,
        string|null $phone_code = null,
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
        if ($phone_code !== null) {
            $_args['phone_code'] = $phone_code;
        }

        return (bool) $this->mp->account->verifyPhone(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Send an email verification code.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.sendVerifyEmailCode.html
     *
     * @param Type\EmailVerifyPurpose|array $purpose Verification purpose.
     * @param string|null $email The email where to send the code.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\SentEmailCode
     */
    public function sendVerifyEmailCode(
        \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerifyPurpose|array $purpose,
        string|null $email = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\SentEmailCode
    {
        $_args = ['purpose' => $purpose];
        if ($email !== null) {
            $_args['email'] = $email;
        }

        return Hydrator::object($this->mp->account->sendVerifyEmailCode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\SentEmailCode::class);
    }

    /**
     * Verify an email address.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.verifyEmail.html
     *
     * @param Type\EmailVerifyPurpose|array $purpose Verification purpose
     * @param Type\EmailVerification|array $verification Email verification code or token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\EmailVerified
     */
    public function verifyEmail(
        \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerifyPurpose|array $purpose,
        \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerification|array $verification,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmailVerified
    {
        $_args = ['purpose' => $purpose, 'verification' => $verification];

        return Hydrator::object($this->mp->account->verifyEmail(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmailVerified::class);
    }

    /**
     * Initialize a [takeout session, see here » for more
     *     info](https://core.telegram.org/api/takeout).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.initTakeoutSession.html
     *
     * @param bool|null $contacts Whether to export contacts
     * @param bool|null $message_users Whether to export messages in private chats
     * @param bool|null $message_chats Whether to export messages in [basic
     *     groups](https://core.telegram.org/api/channel#basic-groups)
     * @param bool|null $message_megagroups Whether to export messages in
     *     [supergroups](https://core.telegram.org/api/channel#supergroups)
     * @param bool|null $message_channels Whether to export messages in
     *     [channels](https://core.telegram.org/api/channel#channels)
     * @param bool|null $files Whether to export files
     * @param int|null $file_max_size Maximum size of files to export
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\Takeout
     */
    public function initTakeoutSession(
        bool|null $contacts = null,
        bool|null $message_users = null,
        bool|null $message_chats = null,
        bool|null $message_megagroups = null,
        bool|null $message_channels = null,
        bool|null $files = null,
        int|null $file_max_size = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\Takeout
    {
        $_args = [];
        if ($contacts !== null) {
            $_args['contacts'] = $contacts;
        }
        if ($message_users !== null) {
            $_args['message_users'] = $message_users;
        }
        if ($message_chats !== null) {
            $_args['message_chats'] = $message_chats;
        }
        if ($message_megagroups !== null) {
            $_args['message_megagroups'] = $message_megagroups;
        }
        if ($message_channels !== null) {
            $_args['message_channels'] = $message_channels;
        }
        if ($files !== null) {
            $_args['files'] = $files;
        }
        if ($file_max_size !== null) {
            $_args['file_max_size'] = $file_max_size;
        }

        return Hydrator::object($this->mp->account->initTakeoutSession(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\Takeout::class);
    }

    /**
     * Terminate a [takeout session, see here » for more
     *     info](https://core.telegram.org/api/takeout).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.finishTakeoutSession.html
     *
     * @param bool|null $success Data exported successfully
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function finishTakeoutSession(
        bool|null $success = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($success !== null) {
            $_args['success'] = $success;
        }

        return (bool) $this->mp->account->finishTakeoutSession(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Verify an email to use as [2FA recovery method](https://core.telegram.org/api/srp).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.confirmPasswordEmail.html
     *
     * @param string|null $code The phone code that was received after [setting a recovery
     *     email](https://core.telegram.org/api/srp#email-verification)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function confirmPasswordEmail(
        string|null $code = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($code !== null) {
            $_args['code'] = $code;
        }

        return (bool) $this->mp->account->confirmPasswordEmail(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Resend the code to verify an email to use as [2FA recovery
     *     method](https://core.telegram.org/api/srp).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.resendPasswordEmail.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resendPasswordEmail(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->resendPasswordEmail(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Cancel the code that was sent to verify an email to use as [2FA recovery
     *     method](https://core.telegram.org/api/srp).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.cancelPasswordEmail.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function cancelPasswordEmail(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->cancelPasswordEmail(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Whether the user will receive notifications when contacts sign up
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getContactSignUpNotification.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function getContactSignUpNotification(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->getContactSignUpNotification(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Toggle contact sign up notifications
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.setContactSignUpNotification.html
     *
     * @param bool|null $silent Whether to disable contact sign up notifications
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setContactSignUpNotification(
        bool|null $silent = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }

        return (bool) $this->mp->account->setContactSignUpNotification(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Returns list of chats with non-default notification settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getNotifyExceptions.html
     *
     * @param bool|null $compare_sound If set, chats with non-default sound will be returned
     * @param bool|null $compare_stories If set, chats with non-default notification settings for
     *     stories will be returned
     * @param Type\InputNotifyPeer|array|null $peer If specified, only chats of the specified category
     *     will be returned
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getNotifyExceptions(
        bool|null $compare_sound = null,
        bool|null $compare_stories = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputNotifyPeer|array|null $peer = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($compare_sound !== null) {
            $_args['compare_sound'] = $compare_sound;
        }
        if ($compare_stories !== null) {
            $_args['compare_stories'] = $compare_stories;
        }
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }

        return Hydrator::object($this->mp->account->getNotifyExceptions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get info about a certain [wallpaper](https://core.telegram.org/api/wallpapers)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getWallPaper.html
     *
     * @param Type\InputWallPaper|array $wallpaper The
     *     [wallpaper](https://core.telegram.org/api/wallpapers)
     *     to get info about
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WallPaper
     */
    public function getWallPaper(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputWallPaper|array $wallpaper,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper
    {
        $_args = ['wallpaper' => $wallpaper];

        return Hydrator::object($this->mp->account->getWallPaper(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class);
    }

    /**
     * Create and upload a new [wallpaper](https://core.telegram.org/api/wallpapers)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.uploadWallPaper.html
     *
     * @param Type\InputFile|string|array|object $file The JPG/PNG wallpaper
     * @param Type\WallPaperSettings|array $settings Wallpaper settings
     * @param bool|null $for_chat Set this flag when uploading wallpapers to be passed to
     *     [messages.setChatWallPaper](https://docs.madelineproto.xyz/API_docs/methods/messages.setChatWallPaper.html).
     * @param string|null $mime_type MIME type of uploaded wallpaper
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WallPaper
     */
    public function uploadWallPaper(
        string|array|object $file,
        \Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings|array $settings,
        bool|null $for_chat = null,
        string|null $mime_type = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper
    {
        $_args = ['file' => $file, 'settings' => $settings];
        if ($for_chat !== null) {
            $_args['for_chat'] = $for_chat;
        }
        if ($mime_type !== null) {
            $_args['mime_type'] = $mime_type;
        }

        return Hydrator::object($this->mp->account->uploadWallPaper(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class);
    }

    /**
     * Install/uninstall [wallpaper](https://core.telegram.org/api/wallpapers)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.saveWallPaper.html
     *
     * @param Type\InputWallPaper|array $wallpaper [Wallpaper](https://core.telegram.org/api/wallpapers)
     *     to install or uninstall
     * @param Type\WallPaperSettings|array $settings Wallpaper settings
     * @param bool|null $unsave Uninstall wallpaper?
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveWallPaper(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputWallPaper|array $wallpaper,
        \Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings|array $settings,
        bool|null $unsave = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['wallpaper' => $wallpaper, 'settings' => $settings];
        if ($unsave !== null) {
            $_args['unsave'] = $unsave;
        }

        return (bool) $this->mp->account->saveWallPaper(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Install [wallpaper](https://core.telegram.org/api/wallpapers)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.installWallPaper.html
     *
     * @param Type\InputWallPaper|array $wallpaper [Wallpaper](https://core.telegram.org/api/wallpapers)
     *     to install
     * @param Type\WallPaperSettings|array $settings [Wallpaper](https://core.telegram.org/api/wallpapers)
     *     settings
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function installWallPaper(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputWallPaper|array $wallpaper,
        \Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings|array $settings,
        array $_extra = [],
    ): bool
    {
        $_args = ['wallpaper' => $wallpaper, 'settings' => $settings];

        return (bool) $this->mp->account->installWallPaper(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Delete all installed [wallpapers](https://core.telegram.org/api/wallpapers), reverting to the
     *     default wallpaper set.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.resetWallPapers.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetWallPapers(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->resetWallPapers(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get media autodownload settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getAutoDownloadSettings.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\AutoDownloadSettings
     */
    public function getAutoDownloadSettings(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\AutoDownloadSettings
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getAutoDownloadSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\AutoDownloadSettings::class);
    }

    /**
     * Change media autodownload settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.saveAutoDownloadSettings.html
     *
     * @param Type\AutoDownloadSettings|array $settings Media autodownload settings
     * @param bool|null $low Whether to save media in the low data usage preset
     * @param bool|null $high Whether to save media in the high data usage preset
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveAutoDownloadSettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\AutoDownloadSettings|array $settings,
        bool|null $low = null,
        bool|null $high = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['settings' => $settings];
        if ($low !== null) {
            $_args['low'] = $low;
        }
        if ($high !== null) {
            $_args['high'] = $high;
        }

        return (bool) $this->mp->account->saveAutoDownloadSettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Upload theme
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.uploadTheme.html
     *
     * @param Type\InputFile|string|array|object $file [Previously
     *     uploaded](https://core.telegram.org/api/themes#uploading-theme-files)
     *     theme file with platform-specific colors for UI
     *     components, can be left unset when creating
     *     themes that only modify the wallpaper or accent
     *     colors.
     * @param Type\InputFile|string|array|object|null $thumb Thumbnail
     * @param string|null $file_name File name
     * @param string|null $mime_type MIME type, must be `application/x-tgtheme-{format}`, where `format`
     *     depends on the client
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Document
     */
    public function uploadTheme(
        string|array|object $file,
        string|array|object|null $thumb = null,
        string|null $file_name = null,
        string|null $mime_type = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Document
    {
        $_args = ['file' => $file];
        if ($thumb !== null) {
            $_args['thumb'] = $thumb;
        }
        if ($file_name !== null) {
            $_args['file_name'] = $file_name;
        }
        if ($mime_type !== null) {
            $_args['mime_type'] = $mime_type;
        }

        return Hydrator::object($this->mp->account->uploadTheme(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Document::class);
    }

    /**
     * Create a theme
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.createTheme.html
     *
     * @param string|null $slug Unique theme ID used to generate [theme deep
     *     links](https://core.telegram.org/api/links#theme-links), can be empty to
     *     autogenerate a random ID.
     * @param string|null $title Theme name
     * @param Type\InputDocument|array|object|null $document Theme file
     * @param list<Type\InputThemeSettings>|null $settings Theme settings, multiple values can be
     *     provided for the different base themes
     *     (day/night mode, etc).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Theme
     */
    public function createTheme(
        string|null $slug = null,
        string|null $title = null,
        array|object|null $document = null,
        array|null $settings = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Theme
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($document !== null) {
            $_args['document'] = $document;
        }
        if ($settings !== null) {
            $_args['settings'] = $settings;
        }

        return Hydrator::object($this->mp->account->createTheme(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Theme::class);
    }

    /**
     * Update theme
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateTheme.html
     *
     * @param Type\InputTheme|array $theme Theme to update
     * @param string|null $format Theme format, a string that identifies the theming engines supported
     *     by the client
     * @param string|null $slug Unique theme ID
     * @param string|null $title Theme name
     * @param Type\InputDocument|array|object|null $document Theme file
     * @param list<Type\InputThemeSettings>|null $settings Theme settings
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Theme
     */
    public function updateTheme(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputTheme|array $theme,
        string|null $format = null,
        string|null $slug = null,
        string|null $title = null,
        array|object|null $document = null,
        array|null $settings = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Theme
    {
        $_args = ['theme' => $theme];
        if ($format !== null) {
            $_args['format'] = $format;
        }
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($document !== null) {
            $_args['document'] = $document;
        }
        if ($settings !== null) {
            $_args['settings'] = $settings;
        }

        return Hydrator::object($this->mp->account->updateTheme(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Theme::class);
    }

    /**
     * Save a theme
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.saveTheme.html
     *
     * @param Type\InputTheme|array $theme Theme to save
     * @param bool|null $unsave Unsave
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveTheme(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputTheme|array $theme,
        bool|null $unsave = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['theme' => $theme];
        if ($unsave !== null) {
            $_args['unsave'] = $unsave;
        }

        return (bool) $this->mp->account->saveTheme(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Install a theme
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.installTheme.html
     *
     * @param bool|null $dark Whether to install the dark version
     * @param Type\InputTheme|array|null $theme Theme to install
     * @param string|null $format Theme format, a string that identifies the theming engines supported
     *     by the client
     * @param Type\BaseTheme|array|null $base_theme Indicates a basic theme provided by all clients
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function installTheme(
        bool|null $dark = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputTheme|array|null $theme = null,
        string|null $format = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\BaseTheme|array|null $base_theme = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($dark !== null) {
            $_args['dark'] = $dark;
        }
        if ($theme !== null) {
            $_args['theme'] = $theme;
        }
        if ($format !== null) {
            $_args['format'] = $format;
        }
        if ($base_theme !== null) {
            $_args['base_theme'] = $base_theme;
        }

        return (bool) $this->mp->account->installTheme(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get theme information
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getTheme.html
     *
     * @param Type\InputTheme|array $theme Theme
     * @param string|null $format Theme format, a string that identifies the theming engines supported
     *     by the client
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Theme
     */
    public function getTheme(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputTheme|array $theme,
        string|null $format = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Theme
    {
        $_args = ['theme' => $theme];
        if ($format !== null) {
            $_args['format'] = $format;
        }

        return Hydrator::object($this->mp->account->getTheme(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Theme::class);
    }

    /**
     * Get installed themes
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getThemes.html
     *
     * @param string|null $format Theme format, a string that identifies the theming engines supported
     *     by the client
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\Themes
     */
    public function getThemes(
        string|null $format = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\Themes
    {
        $_args = [];
        if ($format !== null) {
            $_args['format'] = $format;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getThemes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\Themes::class);
    }

    /**
     * Set sensitive content settings (for viewing or hiding NSFW content)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.setContentSettings.html
     *
     * @param bool|null $sensitive_enabled Enable NSFW content
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setContentSettings(
        bool|null $sensitive_enabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($sensitive_enabled !== null) {
            $_args['sensitive_enabled'] = $sensitive_enabled;
        }

        return (bool) $this->mp->account->setContentSettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get sensitive content settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getContentSettings.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\ContentSettings
     */
    public function getContentSettings(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\ContentSettings
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getContentSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\ContentSettings::class);
    }

    /**
     * Get info about multiple [wallpapers](https://core.telegram.org/api/wallpapers)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getMultiWallPapers.html
     *
     * @param list<Type\InputWallPaper>|null $wallpapers [Wallpapers](https://core.telegram.org/api/wallpapers)
     *     to fetch info about
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\WallPaper>
     */
    public function getMultiWallPapers(
        array|null $wallpapers = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($wallpapers !== null) {
            $_args['wallpapers'] = $wallpapers;
        }

        return Hydrator::list($this->mp->account->getMultiWallPapers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class);
    }

    /**
     * Get global privacy settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getGlobalPrivacySettings.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\GlobalPrivacySettings
     */
    public function getGlobalPrivacySettings(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\GlobalPrivacySettings
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getGlobalPrivacySettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\GlobalPrivacySettings::class);
    }

    /**
     * Set global privacy settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.setGlobalPrivacySettings.html
     *
     * @param Type\GlobalPrivacySettings|array $settings Global privacy settings
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\GlobalPrivacySettings
     */
    public function setGlobalPrivacySettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\GlobalPrivacySettings|array $settings,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\GlobalPrivacySettings
    {
        $_args = ['settings' => $settings];

        return Hydrator::object($this->mp->account->setGlobalPrivacySettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\GlobalPrivacySettings::class);
    }

    /**
     * Report a profile photo of a dialog
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.reportProfilePhoto.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The dialog
     * @param Type\InputPhoto|array|object $photo_id Dialog photo ID
     * @param Type\ReportReason|array $reason Report reason
     * @param string|null $message Comment for report moderation
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportProfilePhoto(
        int|string|array|object $peer,
        array|object $photo_id,
        \Bazzastyle\BazzaUserBot\Tl\Type\ReportReason|array $reason,
        string|null $message = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'photo_id' => $photo_id, 'reason' => $reason];
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return (bool) $this->mp->account->reportProfilePhoto(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Initiate a 2FA password reset: can only be used if the user is already logged-in, [see here
     *     for more info »](https://core.telegram.org/api/srp#password-reset)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.resetPassword.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\ResetPasswordResult
     */
    public function resetPassword(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\ResetPasswordResult
    {
        $_args = [];

        return Hydrator::object($this->mp->account->resetPassword(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\ResetPasswordResult::class);
    }

    /**
     * Abort a pending 2FA password reset, [see here for more info
     *     »](https://core.telegram.org/api/srp#password-reset)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.declinePasswordReset.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function declinePasswordReset(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->declinePasswordReset(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get all available chat [themes »](https://core.telegram.org/api/themes).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getChatThemes.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\Themes
     */
    public function getChatThemes(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\Themes
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getChatThemes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\Themes::class);
    }

    /**
     * Set time-to-live of current session
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.setAuthorizationTTL.html
     *
     * @param int|null $authorization_ttl_days Time-to-live of current session in days
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setAuthorizationTTL(
        int|null $authorization_ttl_days = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($authorization_ttl_days !== null) {
            $_args['authorization_ttl_days'] = $authorization_ttl_days;
        }

        return (bool) $this->mp->account->setAuthorizationTTL(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Change settings related to a session.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.changeAuthorizationSettings.html
     *
     * @param bool|null $confirmed If set, [confirms a newly logged in session
     *     »](https://core.telegram.org/api/auth#confirming-login).
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     Session ID from the
     *     [authorization](https://docs.madelineproto.xyz/API_docs/constructors/authorization.html)
     *     constructor, fetchable using
     *     [account.getAuthorizations](https://docs.madelineproto.xyz/API_docs/methods/account.getAuthorizations.html)
     * @param bool|null $encrypted_requests_disabled Whether to enable or disable receiving encrypted
     *     chats: if the flag is not set, the previous setting
     *     is not changed
     * @param bool|null $call_requests_disabled Whether to enable or disable receiving calls: if the
     *     flag is not set, the previous setting is not changed
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function changeAuthorizationSettings(
        bool|null $confirmed = null,
        int|null $hash = null,
        bool|null $encrypted_requests_disabled = null,
        bool|null $call_requests_disabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($confirmed !== null) {
            $_args['confirmed'] = $confirmed;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }
        if ($encrypted_requests_disabled !== null) {
            $_args['encrypted_requests_disabled'] = $encrypted_requests_disabled;
        }
        if ($call_requests_disabled !== null) {
            $_args['call_requests_disabled'] = $call_requests_disabled;
        }

        return (bool) $this->mp->account->changeAuthorizationSettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch saved notification sounds
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getSavedRingtones.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\SavedRingtones
     */
    public function getSavedRingtones(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedRingtones
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getSavedRingtones(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedRingtones::class);
    }

    /**
     * Save or remove saved notification sound.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.saveRingtone.html
     *
     * @param Type\InputDocument|array|object $id Notification sound uploaded using
     *     [account.uploadRingtone](https://docs.madelineproto.xyz/API_docs/methods/account.uploadRingtone.html)
     * @param bool|null $unsave Whether to add or delete the notification sound
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\SavedRingtone
     */
    public function saveRingtone(
        array|object $id,
        bool|null $unsave = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedRingtone
    {
        $_args = ['id' => $id];
        if ($unsave !== null) {
            $_args['unsave'] = $unsave;
        }

        return Hydrator::object($this->mp->account->saveRingtone(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedRingtone::class);
    }

    /**
     * Upload notification sound, use
     *     [account.saveRingtone](https://docs.madelineproto.xyz/API_docs/methods/account.saveRingtone.html)
     *     to convert it and add it to the list of saved notification sounds.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.uploadRingtone.html
     *
     * @param Type\InputFile|string|array|object $file Notification sound
     * @param string|null $file_name File name
     * @param string|null $mime_type MIME type of file
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Document
     */
    public function uploadRingtone(
        string|array|object $file,
        string|null $file_name = null,
        string|null $mime_type = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Document
    {
        $_args = ['file' => $file];
        if ($file_name !== null) {
            $_args['file_name'] = $file_name;
        }
        if ($mime_type !== null) {
            $_args['mime_type'] = $mime_type;
        }

        return Hydrator::object($this->mp->account->uploadRingtone(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Document::class);
    }

    /**
     * Set an [emoji status](https://core.telegram.org/api/emoji-status)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateEmojiStatus.html
     *
     * @param Type\EmojiStatus|array $emoji_status [Emoji
     *     status](https://core.telegram.org/api/emoji-status)
     *     to set
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateEmojiStatus(
        \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus|array $emoji_status,
        array $_extra = [],
    ): bool
    {
        $_args = ['emoji_status' => $emoji_status];

        return (bool) $this->mp->account->updateEmojiStatus(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get a list of default suggested [emoji statuses](https://core.telegram.org/api/emoji-status)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getDefaultEmojiStatuses.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\EmojiStatuses
     */
    public function getDefaultEmojiStatuses(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getDefaultEmojiStatuses(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses::class);
    }

    /**
     * Get recently used [emoji statuses](https://core.telegram.org/api/emoji-status)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getRecentEmojiStatuses.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\EmojiStatuses
     */
    public function getRecentEmojiStatuses(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getRecentEmojiStatuses(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses::class);
    }

    /**
     * Clears list of recently used [emoji statuses](https://core.telegram.org/api/emoji-status)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.clearRecentEmojiStatuses.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function clearRecentEmojiStatuses(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->clearRecentEmojiStatuses(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Reorder usernames associated with the currently logged-in user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.reorderUsernames.html
     *
     * @param list<string>|null $order The new order for active usernames. All active usernames must be
     *     specified.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderUsernames(
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->account->reorderUsernames(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Activate or deactivate a purchased [fragment.com](https://fragment.com) username associated
     *     to the currently logged-in user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.toggleUsername.html
     *
     * @param string|null $username Username
     * @param bool|null $active Whether to activate or deactivate it
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleUsername(
        string|null $username = null,
        bool|null $active = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($username !== null) {
            $_args['username'] = $username;
        }
        if ($active !== null) {
            $_args['active'] = $active;
        }

        return (bool) $this->mp->account->toggleUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get a set of suggested [custom emoji stickers](https://core.telegram.org/api/custom-emoji)
     *     that can be [used as profile
     *     picture](https://core.telegram.org/api/files#sticker-profile-pictures)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getDefaultProfilePhotoEmojis.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EmojiList
     */
    public function getDefaultProfilePhotoEmojis(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getDefaultProfilePhotoEmojis(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList::class);
    }

    /**
     * Get a set of suggested [custom emoji stickers](https://core.telegram.org/api/custom-emoji)
     *     that can be [used as group
     *     picture](https://core.telegram.org/api/files#sticker-profile-pictures)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getDefaultGroupPhotoEmojis.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EmojiList
     */
    public function getDefaultGroupPhotoEmojis(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getDefaultGroupPhotoEmojis(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList::class);
    }

    /**
     * Get autosave settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getAutoSaveSettings.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\AutoSaveSettings
     */
    public function getAutoSaveSettings(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\AutoSaveSettings
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getAutoSaveSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\AutoSaveSettings::class);
    }

    /**
     * Modify autosave settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.saveAutoSaveSettings.html
     *
     * @param Type\AutoSaveSettings|array $settings The new autosave settings
     * @param bool|null $users Whether the new settings should affect all private chats
     * @param bool|null $chats Whether the new settings should affect all groups
     * @param bool|null $broadcasts Whether the new settings should affect all
     *     [channels](https://core.telegram.org/api/channel)
     * @param Type\InputPeer|int|string|array|object|null $peer Whether the new settings should affect a
     *     specific peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveAutoSaveSettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings|array $settings,
        bool|null $users = null,
        bool|null $chats = null,
        bool|null $broadcasts = null,
        int|string|array|object|null $peer = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['settings' => $settings];
        if ($users !== null) {
            $_args['users'] = $users;
        }
        if ($chats !== null) {
            $_args['chats'] = $chats;
        }
        if ($broadcasts !== null) {
            $_args['broadcasts'] = $broadcasts;
        }
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }

        return (bool) $this->mp->account->saveAutoSaveSettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Clear all peer-specific autosave settings.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.deleteAutoSaveExceptions.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteAutoSaveExceptions(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->account->deleteAutoSaveExceptions(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Invalidate the specified login codes, see [here
     *     »](https://core.telegram.org/api/auth#invalidating-login-codes) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.invalidateSignInCodes.html
     *
     * @param list<string>|null $codes The login codes to invalidate.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function invalidateSignInCodes(
        array|null $codes = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($codes !== null) {
            $_args['codes'] = $codes;
        }

        return (bool) $this->mp->account->invalidateSignInCodes(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Update the [accent color and background custom emoji
     *     »](https://core.telegram.org/api/colors) of the current account.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateColor.html
     *
     * @param bool|null $for_profile Whether to change the accent color emoji pattern of the profile
     *     page; otherwise, the accent color and emoji pattern of messages
     *     will be changed.
     * @param Type\PeerColor|array|null $color
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateColor(
        bool|null $for_profile = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor|array|null $color = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($for_profile !== null) {
            $_args['for_profile'] = $for_profile;
        }
        if ($color !== null) {
            $_args['color'] = $color;
        }

        return (bool) $this->mp->account->updateColor(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get a set of suggested [custom emoji stickers](https://core.telegram.org/api/custom-emoji)
     *     that can be used in an [accent color pattern](https://core.telegram.org/api/colors).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getDefaultBackgroundEmojis.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EmojiList
     */
    public function getDefaultBackgroundEmojis(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getDefaultBackgroundEmojis(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList::class);
    }

    /**
     * Get a list of default suggested [channel emoji
     *     statuses](https://core.telegram.org/api/emoji-status).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getChannelDefaultEmojiStatuses.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\EmojiStatuses
     */
    public function getChannelDefaultEmojiStatuses(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getChannelDefaultEmojiStatuses(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses::class);
    }

    /**
     * Returns fetch the full list of [custom emoji IDs
     *     »](https://core.telegram.org/api/custom-emoji) that cannot be used in [channel emoji
     *     statuses »](https://core.telegram.org/api/emoji-status).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getChannelRestrictedStatusEmojis.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EmojiList
     */
    public function getChannelRestrictedStatusEmojis(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getChannelRestrictedStatusEmojis(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList::class);
    }

    /**
     * Specify a set of [Telegram Business opening
     *     hours](https://core.telegram.org/api/business#opening-hours).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateBusinessWorkHours.html
     *
     * @param Type\BusinessWorkHours|array|null $business_work_hours Opening hours (optional, if not set
     *     removes all opening hours).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateBusinessWorkHours(
        \Bazzastyle\BazzaUserBot\Tl\Type\BusinessWorkHours|array|null $business_work_hours = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($business_work_hours !== null) {
            $_args['business_work_hours'] = $business_work_hours;
        }

        return (bool) $this->mp->account->updateBusinessWorkHours(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * [Businesses »](https://core.telegram.org/api/business#location) may advertise their location
     *     using this method, see [here »](https://core.telegram.org/api/business#location) for more
     *     info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateBusinessLocation.html
     *
     * @param Type\InputGeoPoint|array|null $geo_point Optional, contains a set of geographical
     *     coordinates.
     * @param string|null $address Mandatory when setting/updating the location, contains a textual
     *     description of the address (max 96 UTF-8 chars).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateBusinessLocation(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint|array|null $geo_point = null,
        string|null $address = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($geo_point !== null) {
            $_args['geo_point'] = $geo_point;
        }
        if ($address !== null) {
            $_args['address'] = $address;
        }

        return (bool) $this->mp->account->updateBusinessLocation(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Set a list of [Telegram Business greeting
     *     messages](https://core.telegram.org/api/business#greeting-messages).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateBusinessGreetingMessage.html
     *
     * @param Type\InputBusinessGreetingMessage|array|null $message Greeting message configuration and
     *     contents.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateBusinessGreetingMessage(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessGreetingMessage|array|null $message = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return (bool) $this->mp->account->updateBusinessGreetingMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Set a list of [Telegram Business away
     *     messages](https://core.telegram.org/api/business#away-messages).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateBusinessAwayMessage.html
     *
     * @param Type\InputBusinessAwayMessage|array|null $message Away message configuration and contents.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateBusinessAwayMessage(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessAwayMessage|array|null $message = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return (bool) $this->mp->account->updateBusinessAwayMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Connect a [business bot »](https://core.telegram.org/api/bots/connected-business-bots) to
     *     the current account, or to change the current connection settings.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateConnectedBot.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot to connect or disconnect
     * @param Type\InputBusinessBotRecipients|array $recipients Configuration for the business
     *     connection
     * @param bool|null $deleted Whether to fully disconnect the bot from the current account.
     * @param Type\BusinessBotRights|array|null $rights Business bot rights.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function updateConnectedBot(
        int|string|array|object $bot,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessBotRecipients|array $recipients,
        bool|null $deleted = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\BusinessBotRights|array|null $rights = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['bot' => $bot, 'recipients' => $recipients];
        if ($deleted !== null) {
            $_args['deleted'] = $deleted;
        }
        if ($rights !== null) {
            $_args['rights'] = $rights;
        }

        return Hydrator::object($this->mp->account->updateConnectedBot(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * List all currently connected [business bots
     *     »](https://core.telegram.org/api/bots/connected-business-bots)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getConnectedBots.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\ConnectedBots
     */
    public function getConnectedBots(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\ConnectedBots
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getConnectedBots(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\ConnectedBots::class);
    }

    /**
     * Bots may invoke this method to re-fetch the
     *     [updateBotBusinessConnect](https://docs.madelineproto.xyz/API_docs/constructors/updateBotBusinessConnect.html)
     *     constructor associated with a specific [business `connection_id`, see here
     *     »](https://core.telegram.org/api/bots/connected-business-bots) for more info on connected
     *     business bots.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getBotBusinessConnection.html
     *
     * @param string|null $connection_id [Business connection ID
     *     »](https://core.telegram.org/api/bots/connected-business-bots).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getBotBusinessConnection(
        string|null $connection_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($connection_id !== null) {
            $_args['connection_id'] = $connection_id;
        }

        return Hydrator::object($this->mp->account->getBotBusinessConnection(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Set or remove the [Telegram Business introduction
     *     »](https://core.telegram.org/api/business#business-introduction).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateBusinessIntro.html
     *
     * @param Type\InputBusinessIntro|array|null $intro Telegram Business introduction, to remove it
     *     call the method without setting this flag.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateBusinessIntro(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessIntro|array|null $intro = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($intro !== null) {
            $_args['intro'] = $intro;
        }

        return (bool) $this->mp->account->updateBusinessIntro(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Pause or unpause a specific chat, temporarily disconnecting it from all [business bots
     *     »](https://core.telegram.org/api/bots/connected-business-bots).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.toggleConnectedBotPaused.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat to pause
     * @param bool|null $paused Whether to pause or unpause the chat
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleConnectedBotPaused(
        int|string|array|object $peer,
        bool|null $paused = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($paused !== null) {
            $_args['paused'] = $paused;
        }

        return (bool) $this->mp->account->toggleConnectedBotPaused(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Permanently disconnect a specific chat from all [business bots
     *     »](https://core.telegram.org/api/bots/connected-business-bots) (equivalent to specifying it
     *     in `recipients.exclude_users` during initial configuration with [account.updateConnectedBot
     *     »](https://docs.madelineproto.xyz/API_docs/methods/account.updateConnectedBot.html)); to
     *     reconnect of a chat disconnected using this method the user must reconnect the entire bot by
     *     invoking [account.updateConnectedBot
     *     »](https://docs.madelineproto.xyz/API_docs/methods/account.updateConnectedBot.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.disablePeerConnectedBot.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat to disconnect
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function disablePeerConnectedBot(
        int|string|array|object $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];

        return (bool) $this->mp->account->disablePeerConnectedBot(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Update our [birthday, see here »](https://core.telegram.org/api/profile#birthday) for more
     *     info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateBirthday.html
     *
     * @param Type\Birthday|array|null $birthday Birthday.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateBirthday(
        \Bazzastyle\BazzaUserBot\Tl\Type\Birthday|array|null $birthday = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($birthday !== null) {
            $_args['birthday'] = $birthday;
        }

        return (bool) $this->mp->account->updateBirthday(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Create a [business chat deep link
     *     »](https://core.telegram.org/api/business#business-chat-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.createBusinessChatLink.html
     *
     * @param Type\InputBusinessChatLink|array $link Info about the link to create.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\BusinessChatLink
     */
    public function createBusinessChatLink(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessChatLink|array $link,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\BusinessChatLink
    {
        $_args = ['link' => $link];

        return Hydrator::object($this->mp->account->createBusinessChatLink(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\BusinessChatLink::class);
    }

    /**
     * Edit a created [business chat deep link
     *     »](https://core.telegram.org/api/business#business-chat-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.editBusinessChatLink.html
     *
     * @param Type\InputBusinessChatLink|array $link New link information.
     * @param string|null $slug Slug of the link, obtained as specified [here
     *     »](https://core.telegram.org/api/links#business-chat-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\BusinessChatLink
     */
    public function editBusinessChatLink(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessChatLink|array $link,
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\BusinessChatLink
    {
        $_args = ['link' => $link];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->account->editBusinessChatLink(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\BusinessChatLink::class);
    }

    /**
     * Delete a [business chat deep link
     *     »](https://core.telegram.org/api/business#business-chat-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.deleteBusinessChatLink.html
     *
     * @param string|null $slug Slug of the link, obtained as specified [here
     *     »](https://core.telegram.org/api/links#business-chat-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteBusinessChatLink(
        string|null $slug = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return (bool) $this->mp->account->deleteBusinessChatLink(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * List all created [business chat deep links
     *     »](https://core.telegram.org/api/business#business-chat-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getBusinessChatLinks.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\BusinessChatLinks
     */
    public function getBusinessChatLinks(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\BusinessChatLinks
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getBusinessChatLinks(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\BusinessChatLinks::class);
    }

    /**
     * Resolve a [business chat deep link
     *     »](https://core.telegram.org/api/business#business-chat-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.resolveBusinessChatLink.html
     *
     * @param string|null $slug Slug of the link, obtained as specified [here
     *     »](https://core.telegram.org/api/links#business-chat-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\ResolvedBusinessChatLinks
     */
    public function resolveBusinessChatLink(
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\ResolvedBusinessChatLinks
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->account->resolveBusinessChatLink(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\ResolvedBusinessChatLinks::class);
    }

    /**
     * Associate (or remove) a personal [channel »](https://core.telegram.org/api/channel), that
     *     will be listed on our personal [profile page
     *     »](https://core.telegram.org/api/profile#personal-channel).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updatePersonalChannel.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The channel, pass
     *     [inputChannelEmpty](https://docs.madelineproto.xyz/API_docs/constructors/inputChannelEmpty.html)
     *     to remove it.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updatePersonalChannel(
        int|string|array|object $channel,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];

        return (bool) $this->mp->account->updatePersonalChannel(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Disable or re-enable Telegram ads for the current
     *     [Premium](https://core.telegram.org/api/premium) account.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.toggleSponsoredMessages.html
     *
     * @param bool|null $enabled Enable or disable ads.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleSponsoredMessages(
        bool|null $enabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return (bool) $this->mp->account->toggleSponsoredMessages(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get the current [reaction notification settings
     *     »](https://core.telegram.org/api/reactions#notifications-about-reactions).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getReactionsNotifySettings.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ReactionsNotifySettings
     */
    public function getReactionsNotifySettings(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ReactionsNotifySettings
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getReactionsNotifySettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ReactionsNotifySettings::class);
    }

    /**
     * Change the [reaction notification settings
     *     »](https://core.telegram.org/api/reactions#notifications-about-reactions).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.setReactionsNotifySettings.html
     *
     * @param Type\ReactionsNotifySettings|array $settings New reaction notification settings.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ReactionsNotifySettings
     */
    public function setReactionsNotifySettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\ReactionsNotifySettings|array $settings,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ReactionsNotifySettings
    {
        $_args = ['settings' => $settings];

        return Hydrator::object($this->mp->account->setReactionsNotifySettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ReactionsNotifySettings::class);
    }

    /**
     * Obtain a list of [emoji statuses »](https://core.telegram.org/api/emoji-status) for owned
     *     [collectible gifts](https://core.telegram.org/api/gifts#collectible-gifts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getCollectibleEmojiStatuses.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash for pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\EmojiStatuses
     */
    public function getCollectibleEmojiStatuses(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getCollectibleEmojiStatuses(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses::class);
    }

    /**
     * Get the number of stars we have received from the specified user thanks to [paid messages
     *     »](https://core.telegram.org/api/paid-messages); the received amount will be equal to the
     *     sent amount multiplied by
     *     [stars_paid_message_commission_permille](https://core.telegram.org/api/config#stars-paid-message-commission-permille)
     *     divided by 1000.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getPaidMessagesRevenue.html
     *
     * @param Type\InputUser|int|string|array|object $user_id The user that paid to send us messages.
     * @param Type\InputPeer|int|string|array|object|null $parent_peer If set, can contain the ID of a
     *     [monoforum (channel direct
     *     messages)](https://core.telegram.org/api/monoforum)
     *     to obtain the number of stars the
     *     user has spent to send us direct
     *     messages via the channel.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\PaidMessagesRevenue
     */
    public function getPaidMessagesRevenue(
        int|string|array|object $user_id,
        int|string|array|object|null $parent_peer = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\PaidMessagesRevenue
    {
        $_args = ['user_id' => $user_id];
        if ($parent_peer !== null) {
            $_args['parent_peer'] = $parent_peer;
        }

        return Hydrator::object($this->mp->account->getPaidMessagesRevenue(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\PaidMessagesRevenue::class);
    }

    /**
     * Allow a user to send us messages without paying if [paid messages
     *     »](https://core.telegram.org/api/paid-messages) are enabled.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.toggleNoPaidMessagesException.html
     *
     * @param Type\InputUser|int|string|array|object $user_id The user to exempt or unexempt.
     * @param bool|null $refund_charged If set and `require_payment` is not set, refunds the amounts the
     *     user has already paid us to send us messages (directly or via a
     *     monoforum).
     * @param bool|null $require_payment If set, requires the user to pay in order to send us messages.
     *     Can only be **set** by monoforums, not users, i.e.
     *     `parent_peer` must be set if this flag is set; users must
     *     instead use the
     *     [inputPrivacyKeyNoPaidMessages](https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyKeyNoPaidMessages.html)
     *     privacy setting to remove a previously added exemption. If not
     *     set, allows the user to send us messages without paying (can be
     *     **unset** by both monoforums and users).
     * @param Type\InputPeer|int|string|array|object|null $parent_peer If set, applies the setting
     *     within the [monoforum aka direct
     *     messages
     *     »](https://core.telegram.org/api/monoforum)
     *     (pass the ID of the monoforum,
     *     **not** the ID of the associated
     *     channel).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleNoPaidMessagesException(
        int|string|array|object $user_id,
        bool|null $refund_charged = null,
        bool|null $require_payment = null,
        int|string|array|object|null $parent_peer = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['user_id' => $user_id];
        if ($refund_charged !== null) {
            $_args['refund_charged'] = $refund_charged;
        }
        if ($require_payment !== null) {
            $_args['require_payment'] = $require_payment;
        }
        if ($parent_peer !== null) {
            $_args['parent_peer'] = $parent_peer;
        }

        return (bool) $this->mp->account->toggleNoPaidMessagesException(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Changes the main profile tab of the current user, see [here
     *     »](https://core.telegram.org/api/profile#tabs) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.setMainProfileTab.html
     *
     * @param Type\ProfileTab|array $tab The tab to set as main tab.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setMainProfileTab(
        \Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab|array $tab,
        array $_extra = [],
    ): bool
    {
        $_args = ['tab' => $tab];

        return (bool) $this->mp->account->setMainProfileTab(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Adds or removes a song from the current user's profile [see here
     *     »](https://core.telegram.org/api/profile#music) for more info on the music tab of the
     *     profile page.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.saveMusic.html
     *
     * @param Type\InputDocument|array|object $id The song to add or remove; can be an already added
     *     song when reordering songs with `after_id`. Adding an
     *     already added song will never re-add it, only move it
     *     to the top of the song list (or after the song passed
     *     in `after_id`).
     * @param bool|null $unsave If set, removes the song.
     * @param Type\InputDocument|array|object|null $after_id If set, the song will be added after the
     *     passed song (must be already pinned on the
     *     profile).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveMusic(
        array|object $id,
        bool|null $unsave = null,
        array|object|null $after_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($unsave !== null) {
            $_args['unsave'] = $unsave;
        }
        if ($after_id !== null) {
            $_args['after_id'] = $after_id;
        }

        return (bool) $this->mp->account->saveMusic(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch the full list of only the IDs of [songs currently added to the profile, see here
     *     »](https://core.telegram.org/api/profile#music) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getSavedMusicIds.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     Hash [generated »](https://core.telegram.org/api/offsets#hash-generation)
     *     from the previously returned list of IDs.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\SavedMusicIds
     */
    public function getSavedMusicIds(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedMusicIds
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getSavedMusicIds(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedMusicIds::class);
    }

    /**
     * Obtain all [chat themes »](https://core.telegram.org/api/themes#chat-themes) associated to
     *     owned [collectible gifts »](https://core.telegram.org/api/gifts#collectible-gifts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getUniqueGiftChatThemes.html
     *
     * @param string|null $offset
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     Hash from a previously returned
     *     [account.chatThemes](https://docs.madelineproto.xyz/API_docs/constructors/account.chatThemes.html)
     *     constructor, to avoid returning any result if the theme list hasn't
     *     changed.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\ChatThemes
     */
    public function getUniqueGiftChatThemes(
        string|null $offset = null,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\ChatThemes
    {
        $_args = [];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getUniqueGiftChatThemes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\ChatThemes::class);
    }

    /**
     * account.initPasskeyRegistration parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.initPasskeyRegistration.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\PasskeyRegistrationOptions
     */
    public function initPasskeyRegistration(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasskeyRegistrationOptions
    {
        $_args = [];

        return Hydrator::object($this->mp->account->initPasskeyRegistration(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasskeyRegistrationOptions::class);
    }

    /**
     * account.registerPasskey parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.registerPasskey.html
     *
     * @param Type\InputPasskeyCredential|array $credential
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Passkey
     */
    public function registerPasskey(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPasskeyCredential|array $credential,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Passkey
    {
        $_args = ['credential' => $credential];

        return Hydrator::object($this->mp->account->registerPasskey(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Passkey::class);
    }

    /**
     * account.getPasskeys parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getPasskeys.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\Passkeys
     */
    public function getPasskeys(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\Passkeys
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getPasskeys(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\Passkeys::class);
    }

    /**
     * account.deletePasskey parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.deletePasskey.html
     *
     * @param string|null $id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deletePasskey(
        string|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->account->deletePasskey(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * account.confirmBotConnection parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.confirmBotConnection.html
     *
     * @param Type\InputUser|int|string|array|object $bot_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function confirmBotConnection(
        int|string|array|object $bot_id,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot_id' => $bot_id];

        return (bool) $this->mp->account->confirmBotConnection(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * account.getWebBrowserSettings parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getWebBrowserSettings.html
     *
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\WebBrowserSettings
     */
    public function getWebBrowserSettings(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebBrowserSettings
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->account->getWebBrowserSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebBrowserSettings::class);
    }

    /**
     * account.updateWebBrowserSettings parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.updateWebBrowserSettings.html
     *
     * @param bool|null $open_external_browser
     * @param bool|null $display_close_button
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\WebBrowserSettings
     */
    public function updateWebBrowserSettings(
        bool|null $open_external_browser = null,
        bool|null $display_close_button = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebBrowserSettings
    {
        $_args = [];
        if ($open_external_browser !== null) {
            $_args['open_external_browser'] = $open_external_browser;
        }
        if ($display_close_button !== null) {
            $_args['display_close_button'] = $display_close_button;
        }

        return Hydrator::object($this->mp->account->updateWebBrowserSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebBrowserSettings::class);
    }

    /**
     * account.toggleWebBrowserSettingsException parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.toggleWebBrowserSettingsException.html
     *
     * @param bool|null $delete
     * @param bool|null $open_external_browser
     * @param string|null $url
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleWebBrowserSettingsException(
        bool|null $delete = null,
        bool|null $open_external_browser = null,
        string|null $url = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($delete !== null) {
            $_args['delete'] = $delete;
        }
        if ($open_external_browser !== null) {
            $_args['open_external_browser'] = $open_external_browser;
        }
        if ($url !== null) {
            $_args['url'] = $url;
        }

        return Hydrator::object($this->mp->account->toggleWebBrowserSettingsException(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * account.deleteWebBrowserSettingsExceptions parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.deleteWebBrowserSettingsExceptions.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\WebBrowserSettings
     */
    public function deleteWebBrowserSettingsExceptions(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebBrowserSettings
    {
        $_args = [];

        return Hydrator::object($this->mp->account->deleteWebBrowserSettingsExceptions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebBrowserSettings::class);
    }

    /**
     * account.reportSimBindDiagnostics parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.reportSimBindDiagnostics.html
     *
     * @param list<Type\InputSimBindDiagnosticEvent>|null $events
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function reportSimBindDiagnostics(
        array|null $events = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($events !== null) {
            $_args['events'] = $events;
        }

        return Hydrator::object($this->mp->account->reportSimBindDiagnostics(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * account.requestSimBind parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.requestSimBind.html
     *
     * @param Type\CodeSettings|array $settings
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Auth\SentCode
     */
    public function requestSimBind(
        \Bazzastyle\BazzaUserBot\Tl\Type\CodeSettings|array $settings,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
    {
        $_args = ['settings' => $settings];

        return Hydrator::object($this->mp->account->requestSimBind(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class);
    }

    /**
     * account.confirmSimBind parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.confirmSimBind.html
     *
     * @param string|null $phone_code_hash
     * @param string|null $phone_code
     * @param Type\InputSimInfo|array|null $sim
     * @param Type\InputSimStatus|array|null $status
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function confirmSimBind(
        string|null $phone_code_hash = null,
        string|null $phone_code = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSimInfo|array|null $sim = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSimStatus|array|null $status = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($phone_code_hash !== null) {
            $_args['phone_code_hash'] = $phone_code_hash;
        }
        if ($phone_code !== null) {
            $_args['phone_code'] = $phone_code;
        }
        if ($sim !== null) {
            $_args['sim'] = $sim;
        }
        if ($status !== null) {
            $_args['status'] = $status;
        }

        return Hydrator::object($this->mp->account->confirmSimBind(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * account.requestSimBindOutbound parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.requestSimBindOutbound.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\SimBindChallenge
     */
    public function requestSimBindOutbound(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\SimBindChallenge
    {
        $_args = [];

        return Hydrator::object($this->mp->account->requestSimBindOutbound(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\SimBindChallenge::class);
    }

    /**
     * account.confirmSimBindOutbound parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.confirmSimBindOutbound.html
     *
     * @param string|null $token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function confirmSimBindOutbound(
        string|null $token = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($token !== null) {
            $_args['token'] = $token;
        }

        return Hydrator::object($this->mp->account->confirmSimBindOutbound(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * account.getSimBindState parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.getSimBindState.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getSimBindState(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];

        return Hydrator::object($this->mp->account->getSimBindState(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * account.reportSimStatus parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.reportSimStatus.html
     *
     * @param Type\InputSimStatus|array $status
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function reportSimStatus(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSimStatus|array $status,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['status' => $status];

        return Hydrator::object($this->mp->account->reportSimStatus(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * account.requestSimBindNative parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.requestSimBindNative.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Account\SimBindNonce
     */
    public function requestSimBindNative(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Account\SimBindNonce
    {
        $_args = [];

        return Hydrator::object($this->mp->account->requestSimBindNative(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Account\SimBindNonce::class);
    }

    /**
     * account.confirmSimBindNative parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.confirmSimBindNative.html
     *
     * @param Type\InputSimStatus|array $status
     * @param string|null $nonce
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function confirmSimBindNative(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSimStatus|array $status,
        string|null $nonce = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['status' => $status];
        if ($nonce !== null) {
            $_args['nonce'] = $nonce;
        }

        return Hydrator::object($this->mp->account->confirmSimBindNative(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * account.reportSimState parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/account.reportSimState.html
     *
     * @param bool|null $sim_present
     * @param bool|null $sim_changed
     * @param Type\InputSimInfo|array|null $sim
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function reportSimState(
        bool|null $sim_present = null,
        bool|null $sim_changed = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSimInfo|array|null $sim = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($sim_present !== null) {
            $_args['sim_present'] = $sim_present;
        }
        if ($sim_changed !== null) {
            $_args['sim_changed'] = $sim_changed;
        }
        if ($sim !== null) {
            $_args['sim'] = $sim;
        }

        return Hydrator::object($this->mp->account->reportSimState(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }
}
