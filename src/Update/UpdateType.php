<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Update;

/**
 * Tipi di update instradabili dal Router con onUpdateType().
 * I tipi diversi dai messaggi vengono consegnati solo se c'è un handler registrato.
 */
enum UpdateType: string
{
    case Message = 'message';
    case EditedMessage = 'edited_message';
    case ServiceMessage = 'service_message';
    case DeletedMessages = 'deleted_messages';
    case PinnedMessages = 'pinned_messages';
    case Typing = 'typing';
    case UserStatus = 'user_status';
    case ChatParticipant = 'chat_participant';
    case JoinRequest = 'join_request';
    case Other = 'other';

    /** True per i tipi che rappresentano un messaggio (testo, risposte, comandi). */
    public function isMessage(): bool
    {
        return match ($this) {
            self::Message, self::EditedMessage, self::ServiceMessage => true,
            default => false,
        };
    }
}
