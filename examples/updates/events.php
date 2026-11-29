<?php

declare(strict_types=1);

use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\Update\UpdateType;

/** @var Bazzastyle\BazzaUserBot\UserBot $bot */

// Gli eventi diversi dai messaggi arrivano solo se registri qui un handler.
$bot->router
    ->onUpdateType(UpdateType::DeletedMessages, function (Context $c): void {
        $c->logger->info('Cancellati {n} messaggi in chat {chat}', [
            'n' => count($c->update->getMessageIds()),
            'chat' => $c->update->getChatId() ?? '?',
        ]);
    })
    ->onUpdateType(UpdateType::ChatParticipant, function (Context $c): void {
        // $c->update->raw è un danog\MadelineProto\EventHandler\Channel\ChannelParticipant
        $c->logger->info('Cambio partecipante in {chat}: utente {user}', [
            'chat' => $c->update->getChatId() ?? '?',
            'user' => $c->update->getFromId() ?? '?',
        ]);
    });
