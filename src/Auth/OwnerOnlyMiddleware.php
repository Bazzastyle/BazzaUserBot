<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Auth;

use Bazzastyle\BazzaUserBot\Routing\{Context, MiddlewareInterface};
use Bazzastyle\BazzaUserBot\Update\UpdateType;

/**
 * Lascia passare solo i messaggi inviati dall'account stesso (out) o dagli ADMINS.
 * Fondamentale su un userbot: senza, chiunque ti scriva può far scattare i tuoi comandi.
 * Gli eventi che non sono messaggi di testo (typing, stato, ingressi, cancellazioni, messaggi di
 * servizio come "X è entrato") passano sempre: non possono contenere comandi e arrivano al Router
 * solo se li hai richiesti con onUpdateType().
 */
final class OwnerOnlyMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly AdminList $admins)
    {
    }

    public function process(Context $context, \Closure $next): void
    {
        $update = $context->update;

        if ($update->type !== UpdateType::Message && $update->type !== UpdateType::EditedMessage) {
            $next($context);

            return;
        }

        if ($update->isOutgoing() || $this->admins->isAdmin($update->getFromId())) {
            $next($context);

            return;
        }

        $context->stopPropagation();
    }
}
