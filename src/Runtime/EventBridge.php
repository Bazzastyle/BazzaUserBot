<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Runtime;

use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\Update\Update;
use Bazzastyle\BazzaUserBot\UserBot;
use danog\MadelineProto\EventHandler\Attributes\Handler;
use danog\MadelineProto\EventHandler\Update as MadelineUpdate;
use danog\MadelineProto\SimpleEventHandler;

/**
 * Unico punto di accoppiamento con MadelineProto: riceve gli update nativi,
 * li trasforma in Update/Context e li passa al Router. MadelineProto istanzia
 * questa classe da sé, perciò l'UserBot corrente arriva tramite proprietà statica.
 */
final class EventBridge extends SimpleEventHandler
{
    public static ?UserBot $bot = null;

    #[Handler]
    public function handleUpdate(MadelineUpdate $raw): void
    {
        $bot = self::$bot;
        if ($bot === null) {
            return;
        }

        $update = Update::fromRaw($raw);

        if ($update->type->isMessage()) {
            if ($update->isOutgoing() ? !$bot->handleOutgoing : !$bot->handleIncoming) {
                return;
            }
        } elseif (!$bot->router->handlesType($update->type)) {
            // Gli eventi diversi dai messaggi (typing, stato online, ...) sono molto frequenti:
            // si instradano solo se qualcuno li ha richiesti con onUpdateType().
            return;
        }

        try {
            $bot->router->dispatch(new Context($update, $this, $bot->logger));
        } catch (\Throwable $e) {
            // Un handler che esplode non deve mai fermare il loop dell'userbot.
            $bot->logger->error('Eccezione nell\'handler: {error}', ['error' => $e]);
        }
    }

    #[\Override]
    public function getReportPeers(): array
    {
        return self::$bot?->admins->all() ?? [];
    }
}
