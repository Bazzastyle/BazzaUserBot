<?php

declare(strict_types=1);

use Bazzastyle\BazzaUserBot\Auth\OwnerOnlyMiddleware;
use Bazzastyle\BazzaUserBot\UserBot;

require __DIR__ . '/../vendor/autoload.php';

$bot = UserBot::fromEnvFile(__DIR__ . '/.env');

// Sicurezza: reagisci solo ai tuoi messaggi (e agli ADMINS).
$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));

foreach (glob(__DIR__ . '/updates/*.php') as $file) {
    require $file;
}

return $bot;
