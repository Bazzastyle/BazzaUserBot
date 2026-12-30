<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Update;

use danog\MadelineProto\EventHandler\Channel\ChannelParticipant;
use danog\MadelineProto\EventHandler\ChatInviteRequester;
use danog\MadelineProto\EventHandler\Delete;
use danog\MadelineProto\EventHandler\Message;
use danog\MadelineProto\EventHandler\Message\ChannelMessage;
use danog\MadelineProto\EventHandler\Message\GroupMessage;
use danog\MadelineProto\EventHandler\Message\PrivateMessage;
use danog\MadelineProto\EventHandler\Message\ServiceMessage;
use danog\MadelineProto\EventHandler\Pinned;
use danog\MadelineProto\EventHandler\Typing;
use danog\MadelineProto\EventHandler\User\Status;

/**
 * Wrapper tipizzato sull'oggetto update di MadelineProto (`$raw`). Gli accessori
 * leggono le proprietà in modo difensivo, così lo stesso wrapper funziona anche
 * con oggetti fittizi nei test. Per tutto il resto si usa `$raw` direttamente.
 */
final class Update
{
    public function __construct(
        public readonly object $raw,
        public readonly UpdateType $type = UpdateType::Other,
    ) {
    }

    public static function fromRaw(object $raw): self
    {
        $type = match (true) {
            $raw instanceof ServiceMessage => UpdateType::ServiceMessage,
            $raw instanceof Message => ($raw->editDate ?? null) !== null ? UpdateType::EditedMessage : UpdateType::Message,
            $raw instanceof Delete => UpdateType::DeletedMessages,
            $raw instanceof Pinned => UpdateType::PinnedMessages,
            $raw instanceof Typing => UpdateType::Typing,
            $raw instanceof Status => UpdateType::UserStatus,
            $raw instanceof ChannelParticipant => UpdateType::ChatParticipant,
            $raw instanceof ChatInviteRequester => UpdateType::JoinRequest,
            default => UpdateType::Other,
        };

        return new self($raw, $type);
    }

    public function getChatId(): ?int
    {
        return $this->prop('chatId');
    }

    /** Mittente del messaggio o, per gli altri eventi, l'utente coinvolto (typing, stato, ingresso). */
    public function getFromId(): ?int
    {
        return $this->prop('senderId') ?? $this->prop('userId');
    }

    /**
     * Id dei messaggi coinvolti (cancellati o fissati), array vuoto per gli altri update.
     *
     * @return array<int, int>
     */
    public function getMessageIds(): array
    {
        $ids = $this->prop('ids');

        return is_array($ids) ? $ids : [];
    }

    public function getMessageId(): ?int
    {
        return $this->prop('id');
    }

    /** Testo (o didascalia) del messaggio, null se assente/vuoto. */
    public function getText(): ?string
    {
        $text = $this->prop('message');

        return is_string($text) && $text !== '' ? $text : null;
    }

    /** True se il messaggio è stato inviato dall'account dell'userbot. */
    public function isOutgoing(): bool
    {
        return $this->prop('out') === true;
    }

    public function isPrivate(): bool
    {
        return $this->raw instanceof PrivateMessage;
    }

    public function isGroup(): bool
    {
        return $this->raw instanceof GroupMessage;
    }

    public function isChannel(): bool
    {
        return $this->raw instanceof ChannelMessage;
    }

    public function getReplyToMessageId(): ?int
    {
        return $this->prop('replyToMsgId');
    }

    private function prop(string $name): mixed
    {
        return isset($this->raw->{$name}) ? $this->raw->{$name} : null;
    }
}
