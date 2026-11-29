<?php

declare(strict_types=1);

use Bazzastyle\BazzaUserBot\Routing\Context;

/** @var Bazzastyle\BazzaUserBot\UserBot $bot */

$bot->router
    ->command('ping', function (Context $c, string $args): void {
        $c->edit('pong 🏓');
    })
    ->command('id', function (Context $c, string $args): void {
        $c->edit('chat: <code>' . $c->update->getChatId() . '</code>', \danog\MadelineProto\ParseMode::HTML);
    })
    ->regex('/^ciao\b/iu', function (Context $c, array $m): void {
        $c->reply('Ciao!');
    });
