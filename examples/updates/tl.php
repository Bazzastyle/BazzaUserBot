<?php

declare(strict_types=1);

use Bazzastyle\BazzaUserBot\Routing\Context;

/** @var Bazzastyle\BazzaUserBot\UserBot $bot */

// .storia [n] — ultimi n messaggi della chat (default 5), con i metodi TL tipizzati
$bot->router->command('storia', function (Context $c, string $args): void {
    $res = $c->tl()->messages->getHistory(peer: $c->update->getChatId(), limit: max(1, (int) $args ?: 5));

    $lines = [];
    foreach ($res->messages as $m) {
        $lines[] = $m::TL . ' #' . ($m->id ?? '?');
    }
    $c->reply(implode("\n", $lines) ?: 'nessun messaggio');
});
