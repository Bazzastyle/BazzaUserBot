<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Routing;

use Bazzastyle\BazzaUserBot\Update\UpdateType;

/**
 * Dispatcher minimale (comandi, regex, tipo di update, testo/fallback)
 * preceduto da una pipeline di middleware a cipolla. Stessa filosofia di
 * BazzaBot: la registrazione degli handler avviene sempre nel codice
 * dell'userbot, il framework non scansiona mai il filesystem.
 *
 * Ordine di risoluzione: comando -> regex -> onUpdateType -> onText -> fallback.
 * Ogni update raggiunge un solo handler (niente fallthrough).
 */
final class Router
{
    /** @var array<string, callable(Context, string): void> */
    private array $commandHandlers = [];

    /** @var array<int, array{0: string, 1: callable(Context, array<int|string, string>): void}> */
    private array $regexHandlers = [];

    /** @var array<string, callable(Context): void> chiave: UpdateType::value */
    private array $updateTypeHandlers = [];

    /** @var callable(Context): void|null */
    private $textHandler = null;

    /** @var callable(Context): void|null */
    private $fallbackHandler = null;

    /** @var MiddlewareInterface[] */
    private array $middlewares = [];

    private readonly string $commandPattern;
    private readonly string $prefixCharMask;

    /**
     * @param array<int, string> $commandPrefixes simboli che attivano il matching dei comandi,
     *        es. ['.', '/']. Se vuoto vale ['.'] (convenzione tipica degli userbot).
     */
    public function __construct(array $commandPrefixes = [])
    {
        // Unique, because the single-character ones become a character list for ltrim(), where ".." would mean a range.
        $prefixes = array_unique(array_filter($commandPrefixes, static fn (string $prefix): bool => $prefix !== ''));

        if ($prefixes === []) {
            $prefixes = ['.'];
        }

        // I prefissi più lunghi per primi, così un prefisso contenuto in un altro non vince per caso.
        usort($prefixes, static fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        $alternation = implode('|', array_map(
            static fn (string $prefix): string => preg_quote($prefix, '#'),
            $prefixes,
        ));

        $this->commandPattern = '#^(?:' . $alternation . ')([a-zA-Z0-9_]+)(?:@\S+)?(?:\s+(.*))?$#su';
        $this->prefixCharMask = implode('', array_filter($prefixes, static fn (string $p): bool => strlen($p) === 1));
    }

    /**
     * Registra un comando SENZA prefisso ("ping", non ".ping"): lo stesso handler
     * scatta con qualunque prefisso configurato.
     *
     * @param callable(Context, string): void $handler riceve il testo grezzo dopo il comando
     */
    public function command(string $name, callable $handler): static
    {
        $this->commandHandlers[strtolower(ltrim($name, $this->prefixCharMask))] = $handler;

        return $this;
    }

    /**
     * Registra una regex PCRE sul testo (es. '/^ciao\b/iu'). Le regex sono provate
     * in ordine di registrazione.
     *
     * @param callable(Context, array<int|string, string>): void $handler riceve i match di preg_match
     */
    public function regex(string $pattern, callable $handler): static
    {
        $this->regexHandlers[] = [$pattern, $handler];

        return $this;
    }

    /**
     * Handler per un intero tipo di update (messaggio modificato, servizio, ...).
     * Uno per tipo, l'ultima chiamata vince. Provato dopo comandi/regex, prima di onText().
     *
     * @param callable(Context): void $handler
     */
    public function onUpdateType(UpdateType $type, callable $handler): static
    {
        $this->updateTypeHandlers[$type->value] = $handler;

        return $this;
    }

    /** @param callable(Context): void $handler messaggi di testo che non sono comandi */
    public function onText(callable $handler): static
    {
        $this->textHandler = $handler;

        return $this;
    }

    /** @param callable(Context): void $handler ultima spiaggia se nient'altro ha corrisposto */
    public function fallback(callable $handler): static
    {
        $this->fallbackHandler = $handler;

        return $this;
    }

    public function middleware(MiddlewareInterface $middleware): static
    {
        $this->middlewares[] = $middleware;

        return $this;
    }

    /** True se per questo tipo esiste un handler dedicato (il bridge ignora gli update non richiesti). */
    public function handlesType(UpdateType $type): bool
    {
        return isset($this->updateTypeHandlers[$type->value]);
    }

    public function dispatch(Context $context): void
    {
        $terminal = function (Context $context): void {
            if (!$context->isPropagationStopped()) {
                $this->route($context);
            }
        };

        $chain = array_reduce(
            array_reverse($this->middlewares),
            static fn (\Closure $next, MiddlewareInterface $middleware): \Closure
                => static function (Context $context) use ($middleware, $next): void {
                    if (!$context->isPropagationStopped()) {
                        $middleware->process($context, $next);
                    }
                },
            $terminal,
        );

        $chain($context);
    }

    private function route(Context $context): void
    {
        $update = $context->update;
        $text = $update->getText();

        if ($text !== null) {
            $match = $this->matchCommand($text);
            if ($match !== null && isset($this->commandHandlers[$match[0]])) {
                ($this->commandHandlers[$match[0]])($context, $match[1]);

                return;
            }

            foreach ($this->regexHandlers as [$pattern, $handler]) {
                if (preg_match($pattern, $text, $matches) === 1) {
                    $handler($context, $matches);

                    return;
                }
            }
        }

        if (isset($this->updateTypeHandlers[$update->type->value])) {
            ($this->updateTypeHandlers[$update->type->value])($context);

            return;
        }

        if ($text !== null && $this->textHandler !== null) {
            ($this->textHandler)($context);

            return;
        }

        if ($this->fallbackHandler !== null) {
            ($this->fallbackHandler)($context);
        }
    }

    /**
     * @return array{0: string, 1: string}|null [nomeComando, argomentiGrezzi]
     */
    private function matchCommand(string $text): ?array
    {
        if (!preg_match($this->commandPattern, $text, $matches)) {
            return null;
        }

        return [strtolower($matches[1]), isset($matches[2]) ? trim($matches[2]) : ''];
    }
}
