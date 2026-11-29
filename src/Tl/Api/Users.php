<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "users" (layer 234), tipizzati. Wrapper di $api->users->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Users
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * You cannot use this method directly, use the getPwrChat, getInfo, getFullInfo methods instead
     *     (see https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/users.getUsers.html
     *
     * @param list<Type\InputUser>|null $id List of user identifiers
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\User>
     */
    public function getUsers(
        array|null $id = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::list($this->mp->users->getUsers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * You cannot use this method directly, use the getPwrChat, getInfo, getFullInfo methods instead
     *     (see https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/users.getFullUser.html
     *
     * @param Type\InputUser|int|string|array|object $id User ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Users\UserFull
     */
    public function getFullUser(
        int|string|array|object $id,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Users\UserFull
    {
        $_args = ['id' => $id];

        return Hydrator::object($this->mp->users->getFullUser(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Users\UserFull::class);
    }

    /**
     * Notify the user that the sent [passport](https://core.telegram.org/passport) data contains
     *     some errors The user will not be able to re-submit their Passport data to you until the
     *     errors are fixed (the contents of the field for which you returned the error must change).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/users.setSecureValueErrors.html
     *
     * @param Type\InputUser|int|string|array|object $id The user
     * @param list<Type\SecureValueError>|null $errors Errors
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setSecureValueErrors(
        int|string|array|object $id,
        array|null $errors = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($errors !== null) {
            $_args['errors'] = $errors;
        }

        return (bool) $this->mp->users->setSecureValueErrors(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Check whether we can write to the specified users, used to implement bulk checks for
     *     [Premium-only messages
     *     »](https://core.telegram.org/api/privacy#require-premium-for-new-non-contact-users) and
     *     [paid messages »](https://core.telegram.org/api/paid-messages).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/users.getRequirementsToContact.html
     *
     * @param list<Type\InputUser>|null $id Users to check.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\RequirementToContact>
     */
    public function getRequirementsToContact(
        array|null $id = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::list($this->mp->users->getRequirementsToContact(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\RequirementToContact::class);
    }

    /**
     * Get songs [pinned to the user's profile, see here
     *     »](https://core.telegram.org/api/profile#music) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/users.getSavedMusic.html
     *
     * @param Type\InputUser|int|string|array|object $id The ID of the user.
     * @param int|null $offset Offset for pagination.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash »](https://core.telegram.org/api/offsets#hash-generation) of the IDs
     *     of previously added songs, to avoid returning any result if there was no
     *     change.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Users\SavedMusic
     */
    public function getSavedMusic(
        int|string|array|object $id,
        int|null $offset = null,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Users\SavedMusic
    {
        $_args = ['id' => $id];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->users->getSavedMusic(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Users\SavedMusic::class);
    }

    /**
     * Check if the passed songs are still pinned to the user's profile, or refresh the file
     *     references of songs pinned on a user's profile [see here
     *     »](https://core.telegram.org/api/profile#music) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/users.getSavedMusicByID.html
     *
     * @param Type\InputUser|int|string|array|object $id The ID of the user.
     * @param list<Type\InputDocument>|null $documents The songs (here, `file_reference` can be empty to
     *     refresh file references).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Users\SavedMusic
     */
    public function getSavedMusicByID(
        int|string|array|object $id,
        array|null $documents = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Users\SavedMusic
    {
        $_args = ['id' => $id];
        if ($documents !== null) {
            $_args['documents'] = $documents;
        }

        return Hydrator::object($this->mp->users->getSavedMusicByID(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Users\SavedMusic::class);
    }

    /**
     * users.suggestBirthday parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/users.suggestBirthday.html
     *
     * @param Type\InputUser|int|string|array|object $id
     * @param Type\Birthday|array $birthday
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function suggestBirthday(
        int|string|array|object $id,
        \Bazzastyle\BazzaUserBot\Tl\Type\Birthday|array $birthday,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['id' => $id, 'birthday' => $birthday];

        return Hydrator::object($this->mp->users->suggestBirthday(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }
}
