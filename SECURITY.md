# Security policy

🇬🇧 English · 🇮🇹 [Italiano](#politica-di-sicurezza)

## Supported versions

Security fixes go into the latest release of the current major version (see [VERSIONING.md](VERSIONING.en.md)).
Older versions are not patched: update to the latest release of the line you use or to the next major.

## Reporting a vulnerability

Please **do not open a public issue** for a security problem. Report it privately through GitHub:
[Report a vulnerability](https://github.com/Bazzastyle/BazzaUserBot/security/advisories/new)
(repository **Security** tab → **Report a vulnerability**).

Include the version, what you can do with it, and the smallest example that shows it. This is a one-person project,
so answers are best effort: you should get a first reply within a few days, and a fix or a decision within weeks,
depending on severity. A fix is published as a new release and credited to you if you wish.

## Scope

In scope: the code of this package, above all what decides who can drive an account that is a real person
(`OwnerOnlyMiddleware`, the administrator list, how updates reach handlers), plus configuration and `.env` handling,
file logging, database access and the handling of secrets in logs. Out of scope: userbots built with the framework
(their own handlers and configuration), the session files that MadelineProto writes, Telegram itself, and the
dependencies of the package (MadelineProto included), which should be reported to their own projects.

A userbot controls a real account: keep the session files and the `.env` out of the web root and out of version
control, and always register `OwnerOnlyMiddleware`.

---

## Politica di sicurezza

🇮🇹 Italiano · [🇬🇧 English](#security-policy)

### Versioni supportate

Le correzioni di sicurezza entrano nell'ultima release della versione maggiore corrente (vedi
[VERSIONING.md](VERSIONING.md)). Le versioni precedenti non vengono corrette: aggiorna all'ultima release della linea
che usi o alla maggiore successiva.

### Segnalare una vulnerabilità

**Non aprire una issue pubblica** per un problema di sicurezza. Segnalalo in privato tramite GitHub:
[Report a vulnerability](https://github.com/Bazzastyle/BazzaUserBot/security/advisories/new)
(scheda **Security** del repository → **Report a vulnerability**).

Indica la versione, che cosa si riesce a fare e l'esempio più piccolo che lo mostra. È un progetto di una sola
persona, quindi le risposte sono al meglio delle possibilità: una prima risposta entro pochi giorni e una correzione o
una decisione entro qualche settimana, secondo la gravità. La correzione esce come nuova release e, se vuoi, ti cita.

### Ambito

Rientra: il codice di questo pacchetto, soprattutto ciò che decide chi può comandare un account che è una persona vera
(`OwnerOnlyMiddleware`, la lista degli amministratori, come gli update arrivano agli handler), più la gestione di
configurazione e `.env`, il log su file, l'accesso al database e la gestione dei segreti nei log. Non rientra: gli
userbot costruiti con il framework (i loro handler e la loro configurazione), i file di sessione che scrive
MadelineProto, Telegram stesso e le dipendenze del pacchetto (MadelineProto compreso), da segnalare ai rispettivi
progetti.

Un userbot controlla un account reale: tieni i file di sessione e il `.env` fuori dalla webroot e dal controllo di
versione, e registra sempre `OwnerOnlyMiddleware`.
