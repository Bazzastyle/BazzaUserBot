<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Auth;

use Bazzastyle\BazzaUserBot\Routing\{Context, MiddlewareInterface};

/**
 * Lascia passare solo i messaggi inviati dall'account stesso (out) o dagli ADMINS.
 * Fondamentale su un userbot: senza, chiunque ti scriva può far scattare i tuoi comandi.
 * Gli eventi che non sono messaggi (typing, stato, ingressi, cancellazioni...) passano
 * sempre: arrivano al Router solo se li hai richiesti con onUpdateType().
 */
final class OwnerOnlyMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly AdminList $admins)
    {
    }

    public function process(Context $context, \Closure $next): void
    {
        $update = $context->update;

        if (!$update->type->isMessage()) {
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
