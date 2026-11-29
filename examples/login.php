<?php

declare(strict_types=1);

// Da lanciare una sola volta da CLI: chiede numero, codice (e 2FA) e salva la sessione.
(require __DIR__ . '/bootstrap.php')->login();
