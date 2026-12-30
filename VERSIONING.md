🇮🇹 Italiano · [🇬🇧 English](VERSIONING.en.md)

# Politica di versionamento

Il pacchetto segue il [Semantic Versioning](https://semver.org/lang/it/): `MAGGIORE.MINORE.PATCH`.
Da 1.1.0 i tag hanno **tre componenti** (`1.1.0`, non `1.1`).

## Che cos'è l'API pubblica

Coperta dalla politica:

- le classi e i metodi pubblici di `UserBot`, `Router`, `Context`, `Update`, `UpdateType`, `Config`, `Env`,
  `AdminList`, `OwnerOnlyMiddleware`, `MiddlewareInterface`, il database, il logger e le eccezioni;
- le variabili d'ambiente documentate in `.env.example`;
- le classi di `src/Tl/` (`Tl\Api`, `Tl\Type`, `Tl\Constructor`), **chiamate con argomenti con nome** (vedi sotto).

Non coperta: tutto ciò che è `private`, i file in `tools/` e `tests/`, `EventBridge` (è il punto di contatto con
MadelineProto e lo istanzia MadelineProto stesso), il formato dei file di sessione e il testo dei messaggi di log.

## Quando si alza cosa

| Cambia | Versione |
|---|---|
| Correzione di un errore senza cambiare l'API | patch |
| Nuove funzioni, nuovi parametri opzionali **in fondo**, nuova versione di MadelineProto o del layer TL senza rimozioni | minore |
| Rimozione o rinomina di un metodo pubblico, parametro che diventa obbligatorio, tipo accettato ristretto, tipo di ritorno diverso, cambio di default che altera il comportamento in modo incompatibile | **maggiore** |
| Variabile d'ambiente nuova con default che mantiene il comportamento di prima | minore |

Un cambio di comportamento voluto va nel CHANGELOG sotto **Modificato** e, quando può sorprendere, ha una variabile
d'ambiente per tornare al comportamento precedente.

## Le classi TL seguono MadelineProto

`src/Tl/` è generato da `tools/generate-tl.php` a partire dallo schema TL di MadelineProto e va rigenerato a ogni suo
aggiornamento. Il layer lo decide Telegram: un metodo o un costruttore può cambiare parametri o sparire.

- **l'unico uso supportato è con argomenti con nome**: `$c->tl()->messages->getHistory(peer: $id, limit: 10)`;
- nuovi metodi, costruttori e parametri escono in una release minore;
- se Telegram **rimuove** qualcosa, la rimozione esce in una release minore ed è elencata nel CHANGELOG sotto
  **Rotture**: non dipende dal pacchetto e non si può rimandare a una maggiore.

## Come si pubblica

1. Si aggiorna il CHANGELOG (`CHANGELOG.md` e `CHANGELOG.en.md`): la sezione "Non rilasciato" diventa la nuova versione.
2. Test, PHPStan e controllo della copertura passano in locale (`composer test`, `composer analyse`).
3. Commit sul ramo `master`.
4. Tag annotato a tre componenti **su quel commit**: `git tag -a 1.3.3 -m "1.3.3"` e `git push origin 1.3.3`.
   Un tag non va mai messo su un commit che non è nella storia di `master` (è successo con `1.3.0`, vedi il CHANGELOG).
5. Packagist legge il tag da solo; si controlla che la nuova versione compaia.
