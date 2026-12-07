# Servicedocument Stegemann Vinyl

Wie doet wat om de website van Stegemann Vinyl veilig en werkend te houden. Dit
document is de afspraak tussen de familie Stegemann en de beheerder.

WordPress is onderhoudsgevoelig: de meeste gehackte websites zijn gehackt via een
bekend lek in een verouderde plug-in. Daarom staat hier wat automatisch gaat, wat
iemand met de hand doet en hoe vaak.

---

## 1. Wie doet wat

| Rol | Wie | Verantwoordelijk voor |
| --- | --- | --- |
| **Beheerder** (Administrator) | de ontwikkelaar, later de hosting­partij | updates, back-ups, herstellen, accounts aanmaken en blokkeren, instellingen, plug-ins |
| **Winkel en forum** (Shop manager + Moderator) | vader en zoon Stegemann | bestellingen, platen, voorraad, forum modereren |
| **Klant / forumlid** (Klant + Deelnemer) | bezoekers | hun eigen account en hun eigen berichten |

Een Shop manager kan bewust **geen** plug-ins installeren en **geen** instellingen
wijzigen. Raakt iemand aan het wachtwoord van de familie, dan kan hij de site niet
overnemen.

### Contact

| Wat | Wie | Hoe snel |
| --- | --- | --- |
| Site is offline of gehackt | beheerder | zelfde dag |
| Bestelling of plaat klopt niet | familie Stegemann zelf (gebruikershandleiding) | — |
| Privacyverzoek van een klant | familie meldt het, beheerder voert het uit | binnen een maand (wettelijk) |
| Nieuw account of account blokkeren | beheerder | binnen een week |
| Verzoek voor een nieuwe functie | beheerder, in overleg | in overleg |

---

## 2. Wat automatisch gaat

| Wat | Hoe vaak | Waar ingesteld |
| --- | --- | --- |
| Kleine WordPress-updates (beveiliging) | zodra ze uitkomen | `WP_AUTO_UPDATE_CORE = 'minor'` in `wp-config.php` |
| Updates van alle plug-ins en thema's | zodra ze uitkomen | per plug-in en thema aangezet |
| Back-up van de **database** | elke dag, 14 bewaard | UpdraftPlus |
| Back-up van de **bestanden** | elke week, 4 bewaard | UpdraftPlus |
| Onbetaalde, mislukte en geannuleerde bestellingen opruimen | na 1 maand | WooCommerce |
| Inactieve klantaccounts verwijderen | na 24 maanden | WooCommerce |
| Voltooide en terugbetaalde bestellingen anonimiseren | na 7 jaar | WooCommerce |
| IP blokkeren na foute inlogpogingen | direct | Limit Login Attempts Reloaded |

De database gaat dagelijks in de back-up omdat bestellingen elke dag veranderen. De
bestanden (thema, plug-ins, foto's) veranderen bijna nooit, dus die wekelijks.

Controleren of het schema echt loopt:

```bash
docker compose run --rm cli wp cron event list --fields=hook,next_run_relative,recurrence | grep updraft
```

Je hoort dan `updraft_backup_database` (1 day) en `updraft_backup` (1 week) te zien.
In het dashboard staat het onder **UpdraftPlus**: daar zie je wanneer de volgende
back-up gepland staat en welke back-ups er zijn.

---

## 3. Back-ups: twee lagen

Er zijn twee onafhankelijke manieren om een back-up te maken. Dat is bewust: als de
ene faalt, is er nog de andere.

### Laag 1 — UpdraftPlus, in de website zelf

- Loopt automatisch volgens het schema hierboven.
- De familie kan hem **zelf terugzetten** uit het dashboard, zonder technische kennis:
  **UpdraftPlus → Bestaande back-ups → Herstellen**.
- Bedoeld voor "oeps": een plaat per ongeluk verwijderd, een verkeerde instelling.

### Laag 2 — de scripts, buiten de website om

- `./scripts/backup.sh` zet een database-export en een pakket met alle bestanden in
  `backups/<datum-tijd>/`.
- Bedoeld voor het zware werk: vóór een grote update, bij een verhuizing naar een
  andere hoster, of als de website zelf niet meer opstart (dan kan UpdraftPlus ook
  niets meer).

```bash
./scripts/backup.sh
```

Je krijgt twee bestanden:

| Bestand | Inhoud |
| --- | --- |
| `database.sql` | alle bestellingen, platen, accounts en forumberichten |
| `wp-content.tar.gz` | thema, plug-ins en geüploade foto's |

`wp-content/mu-plugins` zit **niet** in de back-up: die map komt uit git en wordt
read-only aan de container gegeven. Zou hij er wel in zitten, dan loopt het
terugzetten vast.

### In productie

Daar komt een derde laag bij: de server-back-up van de hoster. Spreek bij het kiezen
van een hoster af dat er dagelijkse server-back-ups zijn en dat de UpdraftPlus-back-ups
óók naar externe opslag gaan (bijvoorbeeld een cloudmap). Een back-up die op dezelfde
server staat als de website is geen back-up: bij een serverstoring ben je beide kwijt.

---

## 4. Updates uitvoeren

Kleine updates gaan automatisch. Een grote update (een nieuwe hoofdversie van
WordPress of WooCommerce) doet de beheerder bewust, want die kan iets veranderen aan
hoe de winkel werkt.

### Eén commando

```bash
./scripts/update.sh
```

Het script doet dit, in deze volgorde:

1. **Eerst een back-up** (het roept `backup.sh` aan). Gaat de update mis, dan kun je
   terug.
2. Laat zien wat er aan updates klaarstaat.
3. WordPress bijwerken, inclusief de database.
4. Alle plug-ins en thema's bijwerken.
5. De Nederlandse vertalingen bijwerken.
6. Controleren of de WordPress-bestanden nog ongeschonden zijn
   (`wp core verify-checksums`) en een overzicht tonen van alle plug-ins.

### Daarna controleren (vijf minuten werk)

| Controle | Hoe |
| --- | --- |
| De winkel werkt | open de homepage, open een plaat, leg hem in de winkelwagen |
| Afrekenen werkt | ga naar afrekenen en kijk of de verzendkeuze en het totaalbedrag kloppen |
| Het forum werkt | open een topic |
| Het beheer werkt | open **WooCommerce → Bestellingen** |
| Nederlands | kijk of er geen Engelse teksten zijn verschenen |

Gaat er iets mis, zet dan de back-up terug (hoofdstuk 5) en meld het.

### Ritme

| Hoe vaak | Wat |
| --- | --- |
| doorlopend | kleine updates, automatisch |
| 1× per maand (± 1 uur) | `./scripts/update.sh`, daarna de controles, en in het dashboard kijken of de back-ups zijn gelukt |
| 1× per jaar | nakijken of alle vier de plug-ins nog onderhouden worden en nog nodig zijn |
| bij een waarschuwing | direct handelen bij een beveiligingsmelding over een gebruikte plug-in |

---

## 5. Herstellen

### De familie wil iets terugdraaien (meestal genoeg)

Dashboard → **UpdraftPlus → Bestaande back-ups → Herstellen**. Kies of je alleen de
database of ook de bestanden terugzet. UpdraftPlus legt het stap voor stap uit.

### De beheerder zet een scriptback-up terug

```bash
./scripts/restore.sh backups/2026-12-07-142423
```

Het script vraagt eerst om bevestiging: je moet letterlijk **JA** typen. Typ je iets
anders, dan stopt het en is er niets gewijzigd. Daarna zet het de database en de
bestanden terug en spoelt het de permalinks door.

> **Dit overschrijft de huidige database en bestanden en kun je niet ongedaan maken.**
> Twijfel je? Maak eerst een back-up van de huidige situatie met `./scripts/backup.sh`,
> dan kun je altijd nog terug.

Daarna controleren: open de site, kijk of de laatste bestellingen er nog zijn en of de
platen kloppen.

### De website start helemaal niet meer op

```bash
docker compose down -v     # gooit de omgeving weg
./scripts/setup.sh         # bouwt een lege, correct ingerichte site op
./scripts/restore.sh backups/<datum-tijd>
```

Zo ben je weer in de lucht met de gegevens van de laatste back-up. Daarom staat de
hele inrichting als code in git: een nieuwe omgeving opbouwen kost minuten, niet dagen.

---

## 6. Accounts

| Wie | Rol | Wie maakt het aan |
| --- | --- | --- |
| Beheerder | Administrator | eenmalig bij de installatie |
| Vader en zoon Stegemann | Shop manager + Moderator | de beheerder |
| Klanten en forumleden | Klant + Deelnemer | ze maken zelf een account aan op de website |

### Afspraken

- **Ieder zijn eigen account.** Geen gedeeld inlogaccount: anders kun je bij een
  probleem niet zien wie wat heeft gedaan.
- **Geen Administrator voor dagelijks werk.** De familie werkt als Shop manager. Dat
  is genoeg voor alles in de gebruikershandleiding.
- **Lange, unieke wachtwoorden**, en niet hetzelfde wachtwoord als elders. Gebruik een
  wachtwoordmanager.
- **Iemand uit dienst of gestopt?** Meld het de beheerder; het account wordt dezelfde
  dag verwijderd of op Klant gezet.

### Een nieuw medewerkersaccount (beheerder)

**Gebruikers → Gebruiker toevoegen**, rol **Shop manager**. Daarna bij de gebruiker de
bbPress-rol op **Moderator** zetten, anders kan hij het forum niet modereren.

### Een forumlid blokkeren (beheerder)

Een Moderator kan berichten weghalen, maar geen accounts blokkeren. De beheerder zet
bij de gebruiker de bbPress-rol op **Geblokkeerd** (Blocked). Het lid kan dan nog
lezen, niet meer schrijven. Bij spam of misbruik vanaf één internetverbinding kan ook
het IP-adres geblokkeerd worden; dat IP-adres staat bij het bericht en is alleen voor
moderatoren zichtbaar.

### Wachtwoord vergeten

Gebruik **Wachtwoord vergeten?** op het inlogformulier. Lukt dat niet, dan zet de
beheerder een nieuw wachtwoord. De beheerder vraagt nooit per e-mail om een wachtwoord
en jullie sturen het nooit per e-mail of WhatsApp.

---

## 7. Wat buiten deze afspraak valt

Deze punten staan niet in het ontwerp en zijn dus niet gebouwd. Wil je ze later, dan
is het een nieuwe opdracht.

- **iDEAL.** Vraagt een contract met een betaalprovider (bijvoorbeeld Mollie, ongeveer
  € 0,30 per transactie). De demo gebruikt bankoverschrijving.
- **Verzenden naar het buitenland.** Andere verzendkosten en andere btw-regels.
- **Kortingscodes.**
- **Koppeling met de kassa in de winkel.** Nu moet de familie de voorraad zelf
  bijwerken na een verkoop in de winkel. Dit is de meest logische vervolgstap.
- **Productfoto's maken.** Dat doet de familie zelf bij het toevoegen van een plaat.

---

## 8. Kosten

| Post | Kosten |
| --- | --- |
| WordPress, WooCommerce, bbPress, Storefront, UpdraftPlus, Limit Login Attempts | € 0 (open source) |
| Hosting met HTTPS en server-back-ups | ± € 10–20 per maand |
| Domeinnaam (.nl) | ± € 10 per jaar |
| iDEAL via Mollie (als jullie dat willen) | geen vaste kosten, ± € 0,30 per transactie |
| Onderhoud volgens dit document | ± 1 uur per maand |
