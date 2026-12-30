<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Routing;

use Bazzastyle\BazzaUserBot\Exception\BazzaUserBotException;
use Bazzastyle\BazzaUserBot\Tl\Api as TlApi;
use Bazzastyle\BazzaUserBot\Update\Update;
use danog\MadelineProto\EventHandler\Message;
use danog\MadelineProto\ParseMode;
use Psr\Log\LoggerInterface;

/**
 * Trasporta l'Update corrente lungo i middleware fino all'handler.
 * `$api` è l'istanza MadelineProto nativa (`$api->messages->...`, `$api->sendMessage(...)`),
 * non viene riscritta: gli helper qui sotto coprono solo le azioni più comuni.
 */
final class Context
{
    /** @var array<string, mixed> */
    private array $attributes = [];
    private bool $propagationStopped = false;
    private ?TlApi $tl = null;

    public function __construct(
        public readonly Update $update,
        public readonly object $api,
        public readonly LoggerInterface $logger,
    ) {
    }

    /**
     * Metodi TL di MadelineProto con oggetti tipizzati (Tl\Type / Tl\Constructor):
     * `$c->tl()->messages->getHistory(peer: $chatId, limit: 10)` restituisce oggetti, non array.
     */
    public function tl(): TlApi
    {
        return $this->tl ??= new TlApi($this->api);
    }

    public function set(string $key, mixed $value): void
    {
        $this->attributes[$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->attributes[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->attributes);
    }

    /** Interrompe la pipeline: nessun altro middleware né l'handler verranno eseguiti. */
    public function stopPropagation(): void
    {
        $this->propagationStopped = true;
    }

    public function isPropagationStopped(): bool
    {
        return $this->propagationStopped;
    }

    /** Risponde al messaggio corrente (citandolo). */
    public function reply(string $text, ParseMode $parseMode = ParseMode::TEXT): Message
    {
        return $this->message()->reply($text, $parseMode);
    }

    /**
     * Modifica il messaggio corrente (solo se è un messaggio nostro). Per i messaggi
     * altrui risponde invece con un nuovo messaggio, come replyOrEdit() di MadelineProto.
     */
    public function edit(string $text, ParseMode $parseMode = ParseMode::TEXT): Message
    {
        return $this->message()->replyOrEdit($text, $parseMode);
    }

    public function delete(bool $revoke = true): void
    {
        $this->message()->delete($revoke);
    }

    public function react(string|int $reaction): void
    {
        $this->message()->addReaction($reaction);
    }

    /** Invia un messaggio in un'altra chat (id, @username o link). */
    public function sendMessage(int|string $peer, string $text, ParseMode $parseMode = ParseMode::TEXT): Message
    {
        return $this->api->sendMessage(peer: $peer, message: $text, parseMode: $parseMode);
    }

    private function message(): Message
    {
        $raw = $this->update->raw;
        if (!$raw instanceof Message) {
            throw new BazzaUserBotException('Questo update non è un messaggio: reply/edit/delete/react non disponibili.');
        }

        return $raw;
    }
}
